document.addEventListener('DOMContentLoaded', async () => {
    const token = localStorage.getItem('jwt_token');

    // Função para verificar o token no servidor
    async function verifyTokenOnServer(token) {
        try {
            const response = await fetch('https://mygestorexample.codesky.com.br/back/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ action: 'verify' })
            });

            if (!response.ok) {
                throw new Error('Erro na verificação do token');
            }

            const result = await response.json();
            return result.status === 'success';
        } catch (error) {
            return false;
        }
    }

    // Função para mostrar mensagem de login
    function showLoginMessage() {
        // Remove mensagens existentes
        const existingMessage = document.querySelector('.login-message');
        if (existingMessage) existingMessage.remove();

        const message = document.createElement('div');
        message.className = 'login-message';
        message.textContent = "Você precisa estar logado para acessar esta página. Redirecionando...";
        
        // Estilos da mensagem
        message.style.position = "fixed";
        message.style.top = "0";
        message.style.left = "0";
        message.style.width = "100%";
        message.style.backgroundColor = "#f44336";
        message.style.color = "#fff";
        message.style.padding = "1rem";
        message.style.textAlign = "center";
        message.style.zIndex = "9999";
        message.style.boxShadow = "0 2px 5px rgba(0,0,0,0.2)";
        message.style.fontFamily = "Arial, sans-serif";
        message.style.fontSize = "1rem";
        
        document.body.insertBefore(message, document.body.firstChild);

        setTimeout(() => {
            window.location.href = `${window.location.origin}/index.php?redirect=${encodeURIComponent(window.location.pathname)}`;
        }, 3000);
    }

    // Verificação principal
    if (token) {
        try {
            // Verificação básica do token
            const parts = token.split('.');
            if (parts.length !== 3) {
                throw new Error("Formato de token inválido");
            }

            const payload = JSON.parse(atob(parts[1]));

            // Verifica tempo de expiração
            const currentTime = Math.floor(Date.now() / 1000);
            if (payload.exp && payload.exp < currentTime) {
                showLoginMessage();
                return;
            }

            // Verificação no servidor
            const isValid = await verifyTokenOnServer(token);
            if (!isValid) {
                showLoginMessage();
                return;
            }
            
            // Token válido - permite continuar na página
            return;
            
        } catch (e) {
            showLoginMessage();
        }
    } else {
        showLoginMessage();
    }
});
