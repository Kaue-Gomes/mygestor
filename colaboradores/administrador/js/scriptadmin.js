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

// Sidebar item selection
document.querySelectorAll('.sidebar-item').forEach(item => {
    item.addEventListener('click', function () {
        document.querySelectorAll('.sidebar-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
    });
});
// Animation effects for cards
const cards = document.querySelectorAll('.data-card');
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px'
};

const cardObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            cardObserver.unobserve(entry.target);
        }
    });
}, observerOptions);

cards.forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    cardObserver.observe(card);
});




// // Demo notification
// setTimeout(() => {
//     const toast = document.createElement('div');
//     toast.className = 'position-fixed bottom-0 end-0 p-3';
//     toast.style.zIndex = '1080';
//     toast.innerHTML = `
//         <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
//             <div class="toast-header">
//                 <strong class="me-auto">Dashboard</strong>
//                 <small>agora</small>
//                 <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
//             </div>
//             <div class="toast-body">
//                 <div class="d-flex align-items-center">
//                     <i class="fas fa-bell text-primary me-2"></i>
//                     Você tem 3 novas notificações
//                 </div>
//             </div>
//         </div>
//     `;
    
//     document.body.appendChild(toast);
    
//     setTimeout(() => {
//         document.body.removeChild(toast);
//     }, 5000);
// }, 3000);
// // User activity tracking
// let userActivityData = {
//     clicks: 0,
//     hovers: 0,
//     lastActive: new Date()
// };


// Search functionality
const searchBox = document.createElement('div');
searchBox.className = 'input-group mb-4';
searchBox.innerHTML = `
    <span class="input-group-text bg-transparent border-end-0">
        <i class="fas fa-search"></i>
    </span>
    <input type="text" class="form-control border-start-0" placeholder="Pesquisar...">
`;


// Performance optimization - lazy load non-critical elements
function lazyLoadElements() {
    // Wait until user has been on page for a moment
    setTimeout(() => {
        // Create and append welcome banner
        const welcomeBanner = document.createElement('div');
        welcomeBanner.className = 'alert alert-info alert-dismissible fade show';
        welcomeBanner.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle me-2"></i>
                <div>
                    <strong>Bem-vindo ao Dashboard!</strong> Explore as funcionalidades e visualize seus dados em tempo real.
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        // Auto-dismiss after 8 seconds
        setTimeout(() => {
            welcomeBanner.classList.remove('show');
            setTimeout(() => welcomeBanner.remove(), 500);
        }, 8000);
    }, 2000);
}

lazyLoadElements();


// Script para aprimorar a experiência do formulário
document.addEventListener('DOMContentLoaded', function () {
    // Formatação para o campo de valor (R$)
    const valorCompraInput = document.getElementById('valor_compra');
    if (valorCompraInput) {
        valorCompraInput.addEventListener('blur', function () {
            if (this.value) {
                const valorNumerico = parseFloat(this.value.replace(/\./g, '').replace(',', '.'));
                if (!isNaN(valorNumerico)) {
                    this.value = valorNumerico.toFixed(2).replace('.', ',');
                }
            }
        });
    }

    // Preview da imagem
    const fotoInput = document.getElementById('foto');
    if (fotoInput) {
        fotoInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                let previewContainer = document.getElementById('foto-preview');
                if (!previewContainer) {
                    previewContainer = document.createElement('div');
                    previewContainer.id = 'foto-preview';
                    previewContainer.className = 'mt-2 text-center';
                    this.closest('.mb-3')?.appendChild(previewContainer);
                }

                previewContainer.innerHTML = '';

                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-thumbnail mt-2';
                    img.style.maxHeight = '150px';
                    previewContainer.appendChild(img);

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-sm btn-danger mt-2';
                    removeBtn.innerHTML = '<i class="fas fa-trash"></i> Remover foto';
                    removeBtn.onclick = function () {
                        fotoInput.value = '';
                        previewContainer.innerHTML = '';
                    };
                    previewContainer.appendChild(removeBtn);
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // Validação do formulário e envio com fetch
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('formAdicionarVeiculo');
        if (!form) return;
    
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
    
    
            if (!form.checkValidity()) {

                const invalidFields = form.querySelectorAll(':invalid');
                invalidFields.forEach(field => {
                    field.classList.add('shake-animation');
                    setTimeout(() => field.classList.remove('shake-animation'), 500);
                });
    
                if (invalidFields.length > 0) {
                    invalidFields[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    invalidFields[0].focus();
                }
    
                form.classList.add('was-validated');
                return;
            }
    
            
    
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Salvando...';
    
            const formData = new FormData(form);
            
    
            const valorInput = form.querySelector('#valor_compra');
            if (valorInput) {
                const valorCorrigido = valorInput.value.replace(/\./g, '').replace(',', '.');
                formData.set('valor_compra', valorCorrigido);

            }
    
            try {

                const response = await fetch('../../back/vendedor/save_cars.php', {
                    method: 'POST',
                    body: formData
                });
    

    
                const data = await response.json();

    
                btn.disabled = false;
                btn.innerHTML = originalText;
    
                if (data.success) {
                    alert(data.message || 'Veículo cadastrado com sucesso!');
                    form.reset();
                    form.classList.remove('was-validated');
                    const preview = document.getElementById('foto-preview');
                    if (preview) preview.innerHTML = '';
                } else {
                    alert(data.message || 'Erro ao salvar o veículo.');
                }
            } catch (err) {
                console.error('❗ Erro na requisição:', err);
                btn.disabled = false;
                btn.innerHTML = originalText;
                alert('Erro ao enviar os dados. Tente novamente.');
            }
        });
    });
    
    
    // Inicialização das máscaras
    if (typeof IMask !== 'undefined') {
        const valorField = document.getElementById('valor_compra');
        if (valorField) {
            IMask(valorField, {
                mask: Number,
                scale: 2,
                signed: false,
                thousandsSeparator: '.',
                padFractionalZeros: true,
                normalizeZeros: true,
                radix: ',',
                mapToRadix: ['.'],
                min: 0,
                max: 10000000
            });
        }
    }

    // Animações de foco
    const formFields = document.querySelectorAll('.form-control, .form-select');
    formFields.forEach(field => {
        field.addEventListener('focus', function () {
            this.closest('.col-md-4')?.querySelector('.form-label i')?.classList.add('text-primary');
        });

        field.addEventListener('blur', function () {
            this.closest('.col-md-4')?.querySelector('.form-label i')?.classList.remove('text-primary');
        });
    });

    // CSS de animação de erro (shake)
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            50% { transform: translateX(10px); }
            75% { transform: translateX(-10px); }
            100% { transform: translateX(0); }
        }

        .shake-animation {
            animation: shake 0.5s;
            border-color: #e74a3b !important;
        }
    `;
    document.head.appendChild(style);
});
