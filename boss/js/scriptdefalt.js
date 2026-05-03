// Theme Toggle
const themeToggle = document.getElementById('themeToggle');
const themeIcon = themeToggle.querySelector('i');

function setTheme(isDark) {
    document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
    themeIcon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
    localStorage.setItem('dashboard-theme', isDark ? 'dark' : 'light');
}

// Check for saved theme preference
const savedTheme = localStorage.getItem('dashboard-theme');
if (savedTheme) {
    setTheme(savedTheme === 'dark');
} else {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    setTheme(prefersDark);
} 
themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-bs-theme');
    setTheme(currentTheme !== 'dark');
});

// Elementos
const sidebarToggle = document.getElementById('sidebarToggle'); // Botão para telas maiores
const mobileToggle = document.getElementById('mobileToggle'); // Botão para telas menores
const sidebar = document.getElementById('sidebar'); // Menu lateral
const content = document.getElementById('content'); // Conteúdo principal

// Função para alternar o menu em telas maiores
sidebarToggle.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    content.classList.toggle('expanded');
    localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
});

// Função para alternar o menu em telas menores
mobileToggle.addEventListener('click', () => {
    sidebar.classList.toggle('show');
});

// Verifica o estado do menu ao carregar a página
document.addEventListener('DOMContentLoaded', () => {
    const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
    if (isCollapsed) {
        sidebar.classList.add('collapsed');
        content.classList.add('expanded');
    }
});

// Mobile sidebar toggle
const mediaQuery = window.matchMedia('(max-width: 991.98px)');
function handleMediaChange(e) {
    if (e.matches) {
        // Em telas menores
        sidebar.classList.remove('collapsed');
        content.classList.remove('expanded');
        sidebar.classList.add('mobile');
    } else {
        // Em telas maiores
        sidebar.classList.remove('mobile');
        const sidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
        if (sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            content.classList.add('expanded');
        }
    }
}

// Verifica o estado inicial da mídia
handleMediaChange(mediaQuery);

// Adiciona um listener para mudanças no tamanho da tela
mediaQuery.addEventListener('change', handleMediaChange);
document.getElementById('logout-button').addEventListener('click', function() {
        Swal.fire({
            title: 'Sair do sistema?',
            text: 'Você tem certeza que deseja sair?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sim, sair',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('../../back/logout.php', {
                    method: 'POST',
                    credentials: 'same-origin'
                }).then(() => {
                    localStorage.clear();
                    sessionStorage.clear();
                    document.cookie.split(";").forEach(cookie => {
                        const [name] = cookie.split("=");
                        document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                    });

                    Swal.fire({
                        icon: 'success',
                        title: 'Logout realizado!',
                        text: 'Você será redirecionado...',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '../../index.php';
                    });
                }).catch(error => {
                    console.error("Erro ao fazer logout:", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro ao sair',
                        text: 'Ocorreu um problema ao encerrar a sessão.'
                    });
                });
            }
        });
    });
