// ==================================================
// MÓDULO DE NOTIFICAÇÕES
// ==================================================

/**
 * Cria o contêiner de notificações se não existir
 * @returns {HTMLElement} Elemento do contêiner de notificações
 */
function createNotificationContainer() {
    let container = document.querySelector('.notification-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'notification-container';
        document.body.appendChild(container);
    }
    return container;
}

/**
 * Mostra uma notificação estilizada na tela
 * @param {Object} options - Opções de configuração da notificação
 * @param {string} [options.title='Notificação'] - Título da notificação
 * @param {string} [options.message='Esta é uma notificação.'] - Mensagem da notificação
 * @param {string} [options.type='info'] - Tipo da notificação (success, error, warning, info)
 * @param {number} [options.duration=5000] - Duração em milissegundos (0 para não fechar automaticamente)
 * @param {string} [options.icon] - Ícone FontAwesome (sobrescreve o padrão por tipo)
 * @returns {HTMLElement} Elemento da notificação criada
 */
function showNotification(options = {}) {
    const container = createNotificationContainer();
    
    // Configurações padrão
    const defaults = {
        title: 'Notificação',
        message: 'Esta é uma notificação.',
        type: 'info',
        duration: 5000,
        icon: 'info-circle'
    };
    
    // Mescla opções com padrões
    const settings = { ...defaults, ...options };
    
    // Mapeamento de tipos para ícones
    const typeIcons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    
    const icon = settings.icon || typeIcons[settings.type];
    
    // Cria elemento da notificação
    const notification = document.createElement('div');
    notification.className = `notification notification-${settings.type}`;
    notification.innerHTML = `
        <div class="notification-header">
            <div>
                <i class="fas fa-${icon} notification-icon"></i>
                <span>${settings.title}</span>
            </div>
            <button class="notification-close" aria-label="Fechar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="notification-body">
            ${settings.message}
        </div>
        <div class="notification-progress">
            <div class="notification-progress-bar"></div>
        </div>
    `;
    
    container.appendChild(notification);
    
    // Animação de entrada
    setTimeout(() => notification.classList.add('show'), 10);
    
    // Configura barra de progresso
    const progressBar = notification.querySelector('.notification-progress-bar');
    if (progressBar && settings.duration > 0) {
        progressBar.style.transition = `width ${settings.duration}ms linear`;
        setTimeout(() => progressBar.style.width = '0%', 50);
    }
    
    // Configura botão de fechar
    const closeBtn = notification.querySelector('.notification-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => closeNotification(notification));
    }
    
    // Fechamento automático
    if (settings.duration > 0) {
        setTimeout(() => closeNotification(notification), settings.duration);
    }
    
    return notification;
}

/**
 * Fecha uma notificação com animação
 * @param {HTMLElement} notification - Elemento da notificação a ser fechada
 */
function closeNotification(notification) {
    if (!notification) return;
    
    notification.classList.add('hide');
    notification.classList.remove('show');
    
    setTimeout(() => {
        if (notification?.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 300);
}

// ==================================================
// MÓDULO DE INTERAÇÕES DA PÁGINA
// ==================================================

/**
 * Configura os listeners de eventos para elementos da página
 */
function setupPageInteractions() {
    // Botão para mostrar/ocultar formulário de adição
    document.getElementById('btnMostrarFormulario')?.addEventListener('click', function(e) {
        e.preventDefault();
        const secao = document.getElementById('adicionarVeiculoSection');
        secao.style.display = secao.style.display === 'none' ? 'block' : 'none';
    });
    
    // Listeners para botões de edição
    document.querySelectorAll('.btn-primary:not(button[type="submit"])').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const card = this.closest('.card');
            const veiculoNome = card?.querySelector('h5')?.textContent || 'veículo';
            
            showNotification({
                title: 'Editando Veículo',
                message: `Você está editando o ${veiculoNome}`,
                type: 'info',
                duration: 3000
            });
        });
    });
    
    // Listeners para botões de detalhes
    document.querySelectorAll('.btn-outline-primary').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const card = this.closest('.card');
            const veiculoNome = card?.querySelector('h5')?.textContent || 'veículo';
            
            showNotification({
                title: 'Detalhes',
                message: `Visualizando detalhes de ${veiculoNome}`,
                type: 'info',
                duration: 3000
            });
        });
    });
    
    // Listeners para filtros
    document.querySelectorAll('.form-select, .search-input').forEach(filtro => {
        filtro.addEventListener('change', function() {
            if (this.value) {
                showNotification({
                    title: 'Filtro Aplicado',
                    message: `Lista filtrada por: ${this.value}`,
                    type: 'success',
                    duration: 2000
                });
            }
        });
    });
    
    // Carregar mensagens do banco de dados
    carregarMensagens();
}

// ==================================================
// CARREGAMENTO DE MENSAGENS
// ==================================================

async function carregarMensagens() {
    try {
        const response = await fetch('../../back/vendedor/get_mensagens.php');
        const data = await response.json();
        
        if (data.success && data.mensagens && data.mensagens.length > 0) {
            // Exibir a primeira mensagem ativa
            const mensagem = data.mensagens[0];
            showNotification({
                title: mensagem.titulo,
                message: mensagem.conteudo,
                type: 'info',
                duration: 8000
            });
        } else {
            // Se não houver mensagens, exibir mensagem padrão
            showNotification({
                title: 'Bem-vindo!',
                message: 'Sistema de gerenciamento de veículos carregado com sucesso.',
                type: 'info',
                duration: 5000
            });
        }
    } catch (error) {
        console.error('Erro ao carregar mensagens:', error);
        // Em caso de erro, exibir mensagem padrão
        showNotification({
            title: 'Bem-vindo!',
            message: 'Sistema de gerenciamento de veículos carregado com sucesso.',
            type: 'info',
            duration: 5000
        });
    }
}

// ==================================================
// CLASSE DO FORMULÁRIO DE VEÍCULOS
// ==================================================

class FormularioVeiculo {
    constructor() {
        this.currentStep = 1;
        this.totalSteps = 4;
        this.startTime = Date.now();
        this.init();
    }

    /**
     * Inicializa o formulário
     */
    init() {
        this.setupEventListeners();
        this.startTimer();
        this.setupMasks();
        this.updateView();
    }

    /**
     * Configura os listeners de eventos do formulário
     */
    setupEventListeners() {
        // Navegação
        document.getElementById('btnProximo')?.addEventListener('click', () => this.nextStep());
        document.getElementById('btnAnterior')?.addEventListener('click', () => this.prevStep());
        document.getElementById('btnReset')?.addEventListener('click', () => this.resetForm());
        
        // Preview de imagem
        document.getElementById('foto')?.addEventListener('change', (e) => this.previewImage(e));
        
        // Validação
        this.setupRealTimeValidation();
        
        // Submit - CORRIGIDO: remover validação automática do browser
        const form = document.getElementById('formAdicionarVeiculo');
        if (form) {
            form.noValidate = true; // Desabilita validação automática do browser
            form.addEventListener('submit', (e) => this.handleSubmit(e));
        }
    }

    /**
     * Avança para o próximo passo do formulário
     */
    nextStep() {
        if (this.validateCurrentStep() && this.currentStep < this.totalSteps) {
            this.currentStep++;
            this.updateView();
        }
    }

    /**
     * Volta para o passo anterior do formulário
     */
    prevStep() {
        if (this.currentStep > 1) {
            this.currentStep--;
            this.updateView();
        }
    }

    /**
     * Atualiza a visualização do formulário com base no passo atual
     */
    updateView() {
        // Atualiza seções visíveis
        document.querySelectorAll('.form-section').forEach(section => {
            section.classList.remove('active');
        });
        document.querySelector(`[data-section="${this.currentStep}"]`)?.classList.add('active');

        // Atualiza indicadores de progresso
        document.querySelectorAll('.step').forEach((step, index) => {
            const stepNumber = index + 1;
            step.classList.remove('active', 'completed');
            
            if (stepNumber < this.currentStep) {
                step.classList.add('completed');
            } else if (stepNumber === this.currentStep) {
                step.classList.add('active');
            }
        });

        // Atualiza botões
        const btnAnterior = document.getElementById('btnAnterior');
        const btnProximo = document.getElementById('btnProximo');
        const btnSalvar = document.getElementById('btnSalvar');
        
        if (btnAnterior) btnAnterior.style.display = this.currentStep > 1 ? 'block' : 'none';
        if (btnProximo) btnProximo.style.display = this.currentStep < this.totalSteps ? 'block' : 'none';
        if (btnSalvar) btnSalvar.style.display = this.currentStep === this.totalSteps ? 'block' : 'none';

        this.updateProgress();
    }

    /**
     * Atualiza a barra de progresso
     */
    updateProgress() {
        const progress = (this.currentStep / this.totalSteps) * 100;
        const progressBar = document.getElementById('progressBar');
        if (progressBar) {
            progressBar.style.width = `${progress}%`;
        }
    }

    /**
     * Valida os campos do passo atual
     * @returns {boolean} True se todos os campos obrigatórios estiverem válidos
     */
    validateCurrentStep() {
        const currentSection = document.querySelector(`[data-section="${this.currentStep}"]`);
        if (!currentSection) return false;

        const requiredFields = currentSection.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
                
                // Animação de shake
                field.style.animation = 'shake 0.5s';
                setTimeout(() => field.style.animation = '', 500);
            } else {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            }
        });

        if (!isValid) {
            this.showToast('Por favor, preencha todos os campos obrigatórios!', 'error');
        }

        return isValid;
    }

    /**
     * Valida todo o formulário - NOVO MÉTODO
     * @returns {boolean} True se todo o formulário estiver válido
     */
    validateAllSteps() {
        let isValid = true;
        const invalidFields = [];

        // Valida todos os passos
        for (let step = 1; step <= this.totalSteps; step++) {
            const section = document.querySelector(`[data-section="${step}"]`);
            if (!section) continue;

            const requiredFields = section.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                    invalidFields.push({
                        field: field,
                        step: step,
                        name: field.name || field.id,
                        label: field.placeholder || field.name
                    });
                } else {
                    field.classList.remove('is-invalid');
                    field.classList.add('is-valid');
                }
            });
        }

        // Se há campos inválidos, vai para o primeiro passo com erro
        if (!isValid && invalidFields.length > 0) {
            const firstInvalidStep = Math.min(...invalidFields.map(item => item.step));
            this.currentStep = firstInvalidStep;
            this.updateView();
            
            // Focus no primeiro campo inválido
            setTimeout(() => {
                const firstInvalidField = invalidFields.find(item => item.step === firstInvalidStep);
                if (firstInvalidField && firstInvalidField.field) {
                    firstInvalidField.field.focus();
                    firstInvalidField.field.style.animation = 'shake 0.5s';
                    setTimeout(() => firstInvalidField.field.style.animation = '', 500);
                }
            }, 100);

            this.showToast(`Há campos obrigatórios não preenchidos no passo ${firstInvalidStep}!`, 'error');
        }

        return isValid;
    }

    /**
     * Configura validação em tempo real para os campos
     */
    setupRealTimeValidation() {
        document.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('blur', () => {
                if (field.hasAttribute('required')) {
                    if (field.value.trim()) {
                        field.classList.remove('is-invalid');
                        field.classList.add('is-valid');
                    } else {
                        field.classList.remove('is-valid');
                    }
                }
            });

            // Remove estado inválido quando o usuário começa a digitar
            field.addEventListener('input', () => {
                if (field.classList.contains('is-invalid') && field.value.trim()) {
                    field.classList.remove('is-invalid');
                    field.classList.add('is-valid');
                }
            });
        });
    }

    /**
     * Exibe pré-visualização da imagem selecionada
     * @param {Event} event - Evento de change do input file
     */
    previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const previewImage = document.getElementById('previewImage');
                const previewContainer = document.getElementById('previewContainer');
                if (previewImage && previewContainer) {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'block';
                }
            };
            reader.readAsDataURL(file);
        }
    }

    /**
     * Configura máscaras para campos específicos
     */
    setupMasks() {
        const self = this;

        const maskOptions = {
            mask: Number,
            scale: 2,
            signed: false,
            thousandsSeparator: '.',
            radix: ',',
            mapToRadix: ['.'],
            normalizeZeros: true,
            padFractionalZeros: true,
            min: 0,
            max: 999999999.99,
        };

        this.masks = {};

        document.querySelectorAll('.money-input').forEach(input => {
            if (typeof IMask !== 'undefined') {
                const mask = IMask(input, maskOptions);
                this.masks[input.id] = mask;

                mask.on('accept', () => {
                    if (input.id === 'valor_compra' || input.id === 'valor_venda') {
                        self.calculateProfit();
                    }
                });
            }
        });
    }

    /**
     * Converte string de valor para número
     * @param {string} value - Valor formatado (ex: "R$ 1.234,56")
     * @returns {number} Valor numérico
     */
    parseValue(value) {
        if (!value) return 0;
        return parseFloat(value.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
    }

    /**
     * Calcula o lucro entre compra e venda
     */
    calculateProfit() {
        const valorCompraInput = document.getElementById('valor_compra');
        const valorVendaInput = document.getElementById('valor_venda');
        
        if (!valorCompraInput || !valorVendaInput) return;

        const compra = this.parseValue(valorCompraInput.value);
        const venda = this.parseValue(valorVendaInput.value);

        if (compra > 0 && venda > 0) {
            const lucro = venda - compra;
            const margem = ((lucro / compra) * 100).toFixed(1);

            const lucroDisplay = document.getElementById('lucroDisplay');
            const margemDisplay = document.getElementById('margemDisplay');
            const calculoLucro = document.getElementById('calculoLucro');

            if (lucroDisplay && margemDisplay && calculoLucro) {
                lucroDisplay.textContent = lucro.toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });

                margemDisplay.textContent = `${margem}%`;
                calculoLucro.style.display = 'flex';

                lucroDisplay.className = lucro > 0 ? 'valor-display text-success' : 'valor-display text-danger';
            }
        } else {
            const calculoLucro = document.getElementById('calculoLucro');
            if (calculoLucro) {
                calculoLucro.style.display = 'none';
            }
        }
    }

    /**
     * Inicia o timer de preenchimento do formulário
     */
    startTimer() {
        setInterval(() => {
            const elapsed = Date.now() - this.startTime;
            const minutes = Math.floor(elapsed / 60000);
            const seconds = Math.floor((elapsed % 60000) / 1000);
            const tempoFormulario = document.getElementById('tempoFormulario');
            if (tempoFormulario) {
                tempoFormulario.textContent = 
                    `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }
        }, 1000);
    }

    /**
     * Reseta o formulário para o estado inicial
     */
    resetForm() {
        if (confirm('Tem certeza que deseja limpar todos os dados do formulário?')) {
            const form = document.getElementById('formAdicionarVeiculo');
            if (form) {
                form.reset();
            }
            
            document.querySelectorAll('.is-valid, .is-invalid').forEach(el => {
                el.classList.remove('is-valid', 'is-invalid');
            });
            
            const previewContainer = document.getElementById('previewContainer');
            const calculoLucro = document.getElementById('calculoLucro');
            
            if (previewContainer) previewContainer.style.display = 'none';
            if (calculoLucro) calculoLucro.style.display = 'none';
            
            this.currentStep = 1;
            this.updateView();
            this.showToast('Formulário limpo com sucesso!', 'success');
        }
    }

    /**
     * Manipula o envio do formulário
     * @param {Event} event - Evento de submit
     */
async handleSubmit(event) {
    event.preventDefault();

    if (!this.validateAllSteps()) return;

    const form = document.getElementById('formAdicionarVeiculo');
    const submitBtn = document.getElementById('btnSalvar');
    
    if (!form || !submitBtn) return;

    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Salvando...';
    submitBtn.disabled = true;

    const formData = new FormData(form);

    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/vendedor/save_cars.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        submitBtn.innerHTML = '<i class="fas fa-save me-1"></i>Salvar Veículo';
        submitBtn.disabled = false;

        if (data.success) {
            this.showToast('Veículo adicionado com sucesso!', 'success');
            form.reset();
            document.querySelectorAll('.is-valid, .is-invalid').forEach(el => {
                el.classList.remove('is-valid', 'is-invalid');
            });

            // Insere o novo veículo no grid e na tabela sem recarregar
            if (data.veiculo) {
                const gridContainer = document.querySelector('#grid-view .row');
                const tableBody = document.querySelector('#list-view tbody');

                const novoCard = criarCardVeiculo(data.veiculo);
                const novaLinha = criarLinhaTabela(data.veiculo);

                if (gridContainer) gridContainer.prepend(novoCard);
                if (tableBody) tableBody.prepend(novaLinha);
            }

            this.currentStep = 1;
            this.updateView();
        } else {
            this.showToast(data.message || 'Erro ao salvar veículo.', 'error');
        }
    } catch (error) {
        console.error('Erro ao enviar:', error);
        this.showToast('Erro ao enviar os dados. Verifique sua conexão.', 'error');
        submitBtn.innerHTML = '<i class="fas fa-save me-1"></i>Salvar Veículo';
        submitBtn.disabled = false;
    }
}

    /**
     * Exibe um toast message
     * @param {string} message - Mensagem a ser exibida
     * @param {string} [type='info'] - Tipo do toast (info, success, error)
     */
    showToast(message, type = 'info') {
        const typeClass = type === 'error' ? 'danger' : type === 'success' ? 'success' : 'primary';
        const typeIcon = type === 'error' ? 'exclamation-circle' : type === 'success' ? 'check-circle' : 'info-circle';

        const toastHtml = `
            <div class="toast align-items-center text-white bg-${typeClass} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${typeIcon} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        const toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.innerHTML = toastHtml;
        document.body.appendChild(toastContainer);
        
        // Verifica se Bootstrap está disponível
        if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
            const toast = new bootstrap.Toast(toastContainer.querySelector('.toast'));
            toast.show();
        } else {
            // Fallback se Bootstrap não estiver disponível
            const toastElement = toastContainer.querySelector('.toast');
            toastElement.style.display = 'block';
            setTimeout(() => {
                toastElement.style.opacity = '0';
                setTimeout(() => toastContainer.remove(), 300);
            }, 3000);
        }
        
        setTimeout(() => {
            if (toastContainer.parentNode) {
                toastContainer.remove();
            }
        }, 5000);
    }
}

// ==================================================
// INICIALIZAÇÃO DA APLICAÇÃO
// ==================================================

/**
 * Adiciona o CSS de animação shake
 */
function addShakeAnimation() {
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    `;
    document.head.appendChild(style);
}

/**
 * Inicializa a aplicação quando o DOM estiver pronto
 */
document.addEventListener('DOMContentLoaded', () => {
    // Cria contêiner de notificações
    createNotificationContainer();
    
    // Adiciona animação shake
    addShakeAnimation();
    
    // Configura interações da página
    setupPageInteractions();
    
    // Inicializa formulário de veículos
    new FormularioVeiculo();
});
