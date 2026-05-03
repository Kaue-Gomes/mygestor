// Configurações globais
const API_BASE_URL = 'https://mygestorexample.codesky.com.br';
const PUBLIC_PAGES = ['/index.php', '/', '/login.html', '/recuperar-senha.php'];

// Sistema de Autenticação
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
            if (document.getElementById('vendedorLoginBtn')) {
                document.getElementById('vendedorLoginBtn').addEventListener('click', () => this.login('usuario'));
            }
            if (document.getElementById('adminLoginBtn')) {
                document.getElementById('adminLoginBtn').addEventListener('click', () => this.login('administrador'));
            }
        });
    }

    async checkAuthState() {
        const token = localStorage.getItem('jwt_token');
        const currentPath = window.location.pathname;
        const isPublicPage = this.isPublicPage(currentPath);

        if (isPublicPage && !token) {
            return;
        }

        if (isPublicPage && token && await this.verifyToken(token)) {
            this.redirectToDashboard();
            return;
        }

        if (!isPublicPage) {
            if (!token || !(await this.verifyToken(token))) {
                this.redirectToLogin();
            }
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

            const result = await response.json();
            return result.status === 'success';
        } catch (error) {
            console.error('Token verification failed:', error);
            return false;
        }
    }

    async login(tipo) {
        const elements = {
            'usuario': {
                email: 'vendedorUsuario',
                senha: 'vendedorSenha',
                error: 'vendedorError'
            },
            'administrador': {
                email: 'adminUsuario',
                senha: 'adminSenha',
                error: 'adminError'
            },
            'boss': {
                email: 'emailDono',
                senha: 'senhaDono',
                error: 'donoError'
            }
        };

        const config = elements[tipo];
        if (!config) return;

        const email = document.getElementById(config.email).value;
        const senha = document.getElementById(config.senha).value;
        const errorDiv = document.getElementById(config.error);

        errorDiv.innerHTML = '';
        errorDiv.style.display = 'none';

        try {
            const response = await fetch(`${API_BASE_URL}/back/loginback.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ tipo, email, senha })
            });

            const result = await response.json();

            if (result.status === 'sucesso') {
                await this.handleSuccessfulLogin(result, tipo);
            } else {
                this.showError(errorDiv, result.mensagem || 'Erro desconhecido');
            }
        } catch (error) {
            this.showError(errorDiv, 'Erro na conexão com o servidor');
            console.error('Login error:', error);
        }
    }

    async handleSuccessfulLogin(result, tipo) {
        localStorage.clear();
        localStorage.setItem('jwt_token', result.token);
        localStorage.setItem('user_type', tipo);
        localStorage.setItem('user_id', result.id_criptografado);

        const tokenValid = await this.verifyToken(result.token);
        if (!tokenValid) {
            this.showError(document.getElementById(tipo + 'Error'), 'Token inválido gerado');
            return;
        }

        this.processRedirectAfterLogin();
    }

    processRedirectAfterLogin() {
        const urlParams = new URLSearchParams(window.location.search);
        const redirectUrl = urlParams.get('redirect');

        if (redirectUrl && !this.isPublicPage(new URL(redirectUrl, window.location.origin).pathname)) {
            try {
                window.location.href = decodeURIComponent(redirectUrl);
                return;
            } catch (e) {
                console.warn('Invalid redirect URL:', redirectUrl);
            }
        }

        this.redirectToDashboard();
    }

    redirectToDashboard() {
        const userType = localStorage.getItem('user_type');

        const routes = {
            'usuario': '/colaboradores/vendedor/vendas.php',
            'administrador': '/administracao.php',
            'boss': '/boss/principal.php'
        };

        const targetPath = routes[userType];
        if (targetPath && !window.location.pathname.includes(targetPath)) {
            window.location.href = targetPath; // 🚫 Não envia ID na URL
        }
    }

    redirectToLogin() {
        const currentPath = window.location.pathname;
        const cleanPath = currentPath.replace(/\/$/, '');

        const alreadyInLogin = PUBLIC_PAGES.some(page => {
            const cleanPage = page.replace(/\/$/, '');
            return cleanPath.endsWith(cleanPage);
        });

        if (alreadyInLogin) {
            return;
        }

        const returnUrl = encodeURIComponent(window.location.pathname + window.location.search);
        window.location.href = `${API_BASE_URL}/index.php?redirect=${returnUrl}`;
    }

    showError(element, message) {
        element.innerHTML = `<div class="alert alert-danger">${message}</div>`;
        element.style.display = 'block';
    }
}

// Inicialização
// Inicialização
document.addEventListener('DOMContentLoaded', () => {
    const auth = new AuthSystem();

    // Tornar funções globais para o HTML inline funcionar
    window.login = (tipo) => auth.login(tipo);
    window.loginDono = () => auth.login('boss');
    window.startTutorialDono = () => startTutorialDono();
    window.startTutorialColaborador = () => startTutorialColaborador();
});
