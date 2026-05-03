// Configurações JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    
    // Carregar configurações atuais
    carregarConfiguracoes();
    
    // Carregar dados do perfil
    carregarPerfil();
    
    // Inicializar event listeners
    inicializarEventListeners();
});

// Carregar configurações do sistema
async function carregarConfiguracoes() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/configuracoes/get_configuracoes.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const config = await response.json();
        
        if (config.success) {
            aplicarConfiguracoes(config.configuracoes);
        } else {
            console.warn('Usando configurações padrão:', config.message);
            aplicarConfiguracoesPadrao();
        }
    } catch (error) {
        console.error('Erro ao carregar configurações:', error);
        aplicarConfiguracoesPadrao();
    }
}

// Aplicar configurações carregadas
function aplicarConfiguracoes(config) {
    // Configurações gerais
    document.getElementById('alertasColaboradores').checked = config.alertas_colaboradores || false;
    document.getElementById('rankingVendas').checked = config.ranking_vendas || false;
    document.getElementById('valorCompra').checked = config.valor_compra || false;
    document.getElementById('visualizacaoDados').checked = config.visualizacao_dados || false;
    
    // Configurações de notificações
    document.getElementById('notificacoesEmail').checked = config.notificacoes_email || false;
    document.getElementById('notificacoesPush').checked = config.notificacoes_push || false;
    document.getElementById('alertasVendas').checked = config.alertas_vendas || false;
    document.getElementById('relatoriosSemanais').checked = config.relatorios_semanais || false;
    
    // Configurações de segurança
    document.getElementById('autenticacao2Fatores').checked = config.autenticacao_2fatores || false;
    document.getElementById('sessaoAutomatica').checked = config.sessao_automatica || false;
    document.getElementById('logAtividades').checked = config.log_atividades || false;
    document.getElementById('tempoSessao').value = config.tempo_sessao || 30;
    
    
}

// Aplicar configurações padrão
function aplicarConfiguracoesPadrao() {
    const configs = [
        'alertasColaboradores', 'rankingVendas', 'valorCompra', 'visualizacaoDados',
        'notificacoesEmail', 'notificacoesPush', 'alertasVendas', 'sessaoAutomatica', 'logAtividades'
    ];
    
    configs.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.checked = true;
        }
    });
    
    document.getElementById('relatoriosSemanais').checked = false;
    document.getElementById('autenticacao2Fatores').checked = false;
    document.getElementById('tempoSessao').value = 30;
}

// Carregar dados do perfil do usuário
async function carregarPerfil() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/configuracoes/get_perfil.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            preencherFormularioPerfil(data.perfil);
        } else {
            console.warn('Erro ao carregar perfil:', data.message);
        }
    } catch (error) {
        console.error('Erro ao carregar perfil:', error);
    }
}

// Preencher formulário de perfil
function preencherFormularioPerfil(perfil) {
    document.getElementById('nomePerfil').value = perfil.nome || '';
    document.getElementById('emailPerfil').value = perfil.email || '';
    document.getElementById('telefonePerfil').value = perfil.telefone || '';
    document.getElementById('departamentoPerfil').value = perfil.departamento || 'Vendas';
}

// Inicializar event listeners
function inicializarEventListeners() {
    // Salvar configurações
    document.getElementById('salvarConfiguracoes').addEventListener('click', salvarConfiguracoes);
    
    // Restaurar configurações padrão
    document.getElementById('restaurarPadrao').addEventListener('click', restaurarConfiguracoesPadrao);
    
    // Atualizar perfil
    document.getElementById('formPerfil').addEventListener('submit', atualizarPerfil);
    
    // Auto-save para switches
    const switches = document.querySelectorAll('.form-check-input[type="checkbox"]');
    switches.forEach(switchElement => {
        switchElement.addEventListener('change', () => {
            setTimeout(salvarConfiguracoes, 1000);
        });
    });
    
    // Auto-save para tempo de sessão
    document.getElementById('tempoSessao').addEventListener('change', () => {
        setTimeout(salvarConfiguracoes, 1000);
    });
}

// Salvar configurações
async function salvarConfiguracoes() {
    const configData = {
        alertas_colaboradores: document.getElementById('alertasColaboradores').checked,
        ranking_vendas: document.getElementById('rankingVendas').checked,
        valor_compra: document.getElementById('valorCompra').checked,
        visualizacao_dados: document.getElementById('visualizacaoDados').checked,
        notificacoes_email: document.getElementById('notificacoesEmail').checked,
        notificacoes_push: document.getElementById('notificacoesPush').checked,
        alertas_vendas: document.getElementById('alertasVendas').checked,
        relatorios_semanais: document.getElementById('relatoriosSemanais').checked,
        autenticacao_2fatores: document.getElementById('autenticacao2Fatores').checked,
        sessao_automatica: document.getElementById('sessaoAutomatica').checked,
        log_atividades: document.getElementById('logAtividades').checked,
        tempo_sessao: parseInt(document.getElementById('tempoSessao').value)
    };
    
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/configuracoes/salvar_configuracoes.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(configData)
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            mostrarNotificacao('Configurações salvas com sucesso!', 'success');
        } else {
            throw new Error(result.message || 'Erro ao salvar configurações');
        }
    } catch (error) {
        console.error('Erro ao salvar configurações:', error);
        mostrarNotificacao('Erro ao salvar configurações: ' + error.message, 'error');
    }
}

// Restaurar configurações padrão
async function restaurarConfiguracoesPadrao() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/configuracoes/restaurar_padrao.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            aplicarConfiguracoesPadrao();
            mostrarNotificacao('Configurações restauradas para o padrão!', 'success');
        } else {
            throw new Error(result.message || 'Erro ao restaurar configurações');
        }
    } catch (error) {
        console.error('Erro ao restaurar configurações:', error);
        mostrarNotificacao('Erro ao restaurar configurações: ' + error.message, 'error');
    }
}

// Atualizar perfil do usuário
async function atualizarPerfil(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const perfilData = {
        nome: formData.get('nome'),
        email: formData.get('email'),
        telefone: formData.get('telefone'),
        departamento: formData.get('departamento'),
        senha_atual: formData.get('senhaAtual'),
        nova_senha: formData.get('novaSenha')
    };
    
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/configuracoes/atualizar_perfil.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(perfilData)
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            mostrarNotificacao('Perfil atualizado com sucesso!', 'success');
            e.target.reset();
            // Limpar campos de senha
            document.getElementById('senhaAtual').value = '';
            document.getElementById('novaSenha').value = '';
        } else {
            throw new Error(result.message || 'Erro ao atualizar perfil');
        }
    } catch (error) {
        console.error('Erro ao atualizar perfil:', error);
        mostrarNotificacao('Erro ao atualizar perfil: ' + error.message, 'error');
    }
}

// Mostrar notificação
function mostrarNotificacao(mensagem, tipo = 'info') {
    Swal.fire({
        title: tipo === 'success' ? 'Sucesso!' : tipo === 'error' ? 'Erro!' : 'Informação',
        text: mensagem,
        icon: tipo,
        timer: tipo === 'success' ? 2000 : 4000,
        showConfirmButton: tipo !== 'success',
        confirmButtonText: 'OK',
        confirmButtonColor: '#3085d6'
    });
}

// Função para mostrar feedback visual de configurações salvas
function mostrarFeedbackConfiguracoes() {
    const feedback = document.createElement('div');
    feedback.className = 'config-saved';
    feedback.innerHTML = '<i class="fas fa-check me-2"></i>Configurações salvas!';
    feedback.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #28a745;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1050;
        animation: slideInRight 0.3s ease-out;
    `;
    
    document.body.appendChild(feedback);
    
    setTimeout(() => {
        feedback.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => {
            document.body.removeChild(feedback);
        }, 300);
    }, 2000);
}

// Validação de formulário
function validarFormulario(form) {
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        }
    });
    
    return isValid;
}

// Função para exportar configurações
function exportarConfiguracoes() {
    const configs = {
        alertas_colaboradores: document.getElementById('alertasColaboradores').checked,
        ranking_vendas: document.getElementById('rankingVendas').checked,
        valor_compra: document.getElementById('valorCompra').checked,
        visualizacao_dados: document.getElementById('visualizacaoDados').checked,
        notificacoes_email: document.getElementById('notificacoesEmail').checked,
        notificacoes_push: document.getElementById('notificacoesPush').checked,
        alertas_vendas: document.getElementById('alertasVendas').checked,
        relatorios_semanais: document.getElementById('relatoriosSemanais').checked,
        autenticacao_2fatores: document.getElementById('autenticacao2Fatores').checked,
        sessao_automatica: document.getElementById('sessaoAutomatica').checked,
        log_atividades: document.getElementById('logAtividades').checked,
        tempo_sessao: parseInt(document.getElementById('tempoSessao').value)
    };
    
    const dataStr = JSON.stringify(configs, null, 2);
    const dataBlob = new Blob([dataStr], {type: 'application/json'});
    const url = URL.createObjectURL(dataBlob);
    
    const link = document.createElement('a');
    link.href = url;
    link.download = 'configuracoes_sistema.json';
    link.click();
    
    URL.revokeObjectURL(url);
}

// Função para importar configurações
function importarConfiguracoes() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = '.json';
    
    input.onchange = function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const configs = JSON.parse(e.target.result);
                    aplicarConfiguracoes(configs);
                    mostrarNotificacao('Configurações importadas com sucesso!', 'success');
                } catch (error) {
                    mostrarNotificacao('Erro ao importar configurações: arquivo inválido', 'error');
                }
            };
            reader.readAsText(file);
        }
    };
    
    input.click();
}

// Adicionar CSS para animações
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);


