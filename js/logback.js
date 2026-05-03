// Configurações globais
const API_BASE_URL = 'https://mygestorexample.codesky.com.br';
const PUBLIC_PAGES = ['/index', '/', '/login.html', '/recuperar-senha.php'];

class AuthSystem {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.checkAuthState();
    }

    setupEventListeners() {
        document.addEventListener('DOMContentLoaded', () => {
            const vendedorBtn = document.getElementById('vendedorLoginBtn');
            const adminBtn = document.getElementById('adminLoginBtn');
            const donoBtn = document.getElementById('donoLoginBtn');
            
            if (vendedorBtn) vendedorBtn.addEventListener('click', () => this.login('usuario'));
            if (adminBtn) adminBtn.addEventListener('click', () => this.login('administrador'));
            if (donoBtn) donoBtn.addEventListener('click', () => this.login('boss'));
        });
    }

    async checkAuthState() {
        const token = localStorage.getItem('jwt_token');
        const currentPath = window.location.pathname;
        const isPublicPage = this.isPublicPage(currentPath);

        if (isPublicPage && !token) return;

        try {
            if (token) {
                const isValid = await this.verifyToken(token);
                if (isValid && isPublicPage) {
                    this.redirectToDashboard();
                } else if (!isValid && !isPublicPage) {
                    this.redirectToLogin();
                }
            } else if (!isPublicPage) {
                this.redirectToLogin();
            }
        } catch (error) {
            console.error('Erro ao verificar autenticação:', error);
            if (!isPublicPage) this.redirectToLogin();
        }
    }

    isPublicPage(path) {
        const cleanPath = path.replace(/\/$/, '');
        return PUBLIC_PAGES.some(page => {
            const cleanPage = page.replace(/\/$/, '');
            return cleanPath.endsWith(cleanPage);
        });
    }

    async verifyToken(token) {
        try {
            const response = await fetch(`${API_BASE_URL}/back/auth.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ action: 'verify' })
            });

            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const result = await response.json();
            return result.status === 'success';
        } catch (error) {
            console.error('Falha na verificação do token:', error);
            return false;
        }
    }

    async login(tipo) {
        const config = {
            'usuario': { email: 'vendedorUsuario', senha: 'vendedorSenha', error: 'vendedorError' },
            'administrador': { email: 'adminUsuario', senha: 'adminSenha', error: 'adminError' },
            'boss': { email: 'emailDono', senha: 'senhaDono', error: 'donoError' }
        }[tipo];

        if (!config) {
            console.error('Configuração não encontrada para o tipo:', tipo);
            return;
        }

        const email = document.getElementById(config.email)?.value;
        const senha = document.getElementById(config.senha)?.value;
        const errorDiv = document.getElementById(config.error);

        if (!email || !senha) {
            this.showError(errorDiv, 'Preencha todos os campos');
            return;
        }

        try {
            // 1. Primeiro faz o login para obter as informações do usuário
            const loginResponse = await fetch(`${API_BASE_URL}/back/loginback.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ tipo, email, senha })
            });

            const loginResult = await loginResponse.json();
    

            if (loginResponse.ok && loginResult.status === 'sucesso') {
                // 2. Com os dados do usuário, gera o token usando o auth.php
                const tokenResponse = await fetch(`${API_BASE_URL}/back/auth.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        action: 'generate',
                        userId: loginResult.id_criptografado,
                        userEmail: email
                    })
                });

                const tokenResult = await tokenResponse.json();
                
                if (tokenResponse.ok && tokenResult.token) {
                    this.handleLoginSuccess(tokenResult.token, tipo, loginResult.id_criptografado);
                } else {
                    throw new Error(tokenResult.message || 'Falha ao gerar token');
                }
            } else {
                throw new Error(loginResult.mensagem || 'Credenciais inválidas');
            }
        } catch (error) {
            this.showError(errorDiv, error.message || 'Erro no processo de login');
            console.error('Erro no login:', error);
        }
    }

    handleLoginSuccess(token, userType, userId) {
        localStorage.setItem('jwt_token', token);
        localStorage.setItem('user_type', userType);
        localStorage.setItem('user_id', userId || '');
        
        this.redirectToDashboard();
    }

    redirectToDashboard() {
        const userType = localStorage.getItem('user_type');
        const userId = localStorage.getItem('user_id');

        const routes = {
            'usuario': '/colaboradores/vendedor/vendas',
            'administrador': '/colaboradores/administrador/administracao',
            'boss': '/boss/principal'
        };

        const targetPath = routes[userType];
        
        if (targetPath) {
    
            window.location.href = `${targetPath}?id=${encodeURIComponent(userId)}`;
        } else {
            console.error('Tipo de usuário desconhecido:', userType);
            this.showError(document.getElementById('globalError'), 'Tipo de usuário não reconhecido');
        }
    }

    redirectToLogin() {
        if (!this.isPublicPage(window.location.pathname)) {
            const returnUrl = encodeURIComponent(window.location.pathname + window.location.search);
            window.location.href = `${API_BASE_URL}/index?redirect=${returnUrl}`;
        }
    }

    showError(element, message) {
        if (element) {
            element.innerHTML = `<div class="alert alert-danger">${message}</div>`;
            element.style.display = 'block';
        } else {
            console.error('Elemento de erro não encontrado para:', message);
        }
    }
}

// Inicialização
document.addEventListener('DOMContentLoaded', () => {
    const auth = new AuthSystem();
    window.login = (tipo) => auth.login(tipo);
    window.loginDono = () => auth.login('boss');
});
