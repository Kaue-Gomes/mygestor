// Aplicar Configurações do Sistema
// Este arquivo deve ser incluído em todas as páginas para aplicar as configurações do dono

let configuracoesSistema = null;

// Carregar configurações do sistema
async function carregarConfiguracoesSistema() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/configuracoes/get_configuracoes.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            configuracoesSistema = data.configuracoes;
            aplicarConfiguracoesNaPagina();
        } else {
            console.warn('Usando configurações padrão:', data.message);
            aplicarConfiguracoesPadrao();
        }
    } catch (error) {
        console.error('Erro ao carregar configurações:', error);
        aplicarConfiguracoesPadrao();
    }
}

// Aplicar configurações padrão
function aplicarConfiguracoesPadrao() {
    configuracoesSistema = {
        alertas_colaboradores: true,
        ranking_vendas: true,
        valor_compra: true,
        visualizacao_dados: true,
        notificacoes_email: true,
        notificacoes_push: true,
        alertas_vendas: true,
        relatorios_semanais: false,
        autenticacao_2fatores: false,
        sessao_automatica: true,
        log_atividades: true,
        tempo_sessao: 30
    };
    aplicarConfiguracoesNaPagina();
}

// Aplicar configurações na página atual
function aplicarConfiguracoesNaPagina() {
    if (!configuracoesSistema) return;
    
    // Detectar a página atual
    const pagina = detectarPaginaAtual();
    
    switch (pagina) {
        case 'estoque':
            aplicarConfiguracoesEstoque();
            break;
        case 'colaboradores':
            aplicarConfiguracoesColaboradores();
            break;
        case 'dashboard':
            aplicarConfiguracoesDashboard();
            break;
        case 'vendedor':
            aplicarConfiguracoesVendedor();
            break;
        case 'administrador':
            aplicarConfiguracoesAdministrador();
            break;
        default:
            aplicarConfiguracoesGerais();
            break;
    }
}

// Detectar página atual
function detectarPaginaAtual() {
    const pathname = window.location.pathname;
    
    if (pathname.includes('estoque')) return 'estoque';
    if (pathname.includes('colaboradores')) return 'colaboradores';
    if (pathname.includes('gestao-colaboradores')) return 'colaboradores';
    if (pathname.includes('principal') || pathname.includes('dashboard')) return 'dashboard';
    if (pathname.includes('vendedor')) return 'vendedor';
    if (pathname.includes('administrador')) return 'administrador';
    
    return 'geral';
}

// Aplicar configurações específicas do estoque
function aplicarConfiguracoesEstoque() {
    if (!configuracoesSistema.valor_compra) {
        // Ocultar campo de valor de compra
        const valorCompraElements = document.querySelectorAll('#valorCompra, label[for="valorCompra"]');
        valorCompraElements.forEach(el => {
            el.style.display = 'none';
        });
        
        // Remover required do campo
        const valorCompraInput = document.getElementById('valorCompra');
        if (valorCompraInput) {
            valorCompraInput.removeAttribute('required');
        }
    }
    
    if (!configuracoesSistema.ranking_vendas) {
        // Ocultar seções de ranking se existirem
        const rankingElements = document.querySelectorAll('[data-secao="ranking"]');
        rankingElements.forEach(el => {
            el.style.display = 'none';
        });
    }
}

// Aplicar configurações específicas dos colaboradores
function aplicarConfiguracoesColaboradores() {
    if (!configuracoesSistema.alertas_colaboradores) {
        // Ocultar seções de alertas
        const alertaElements = document.querySelectorAll('[data-secao="alertas"]');
        alertaElements.forEach(el => {
            el.style.display = 'none';
        });
    }
    
    if (!configuracoesSistema.ranking_vendas) {
        // Ocultar seções de ranking
        const rankingElements = document.querySelectorAll('[data-secao="ranking"]');
        rankingElements.forEach(el => {
            el.style.display = 'none';
        });
    }
    
    if (!configuracoesSistema.visualizacao_dados) {
        // Limitar visualização de dados
        const dadosCompletosElements = document.querySelectorAll('[data-visualizacao="completa"]');
        dadosCompletosElements.forEach(el => {
            el.style.display = 'none';
        });
    }
}

// Aplicar configurações específicas do dashboard
function aplicarConfiguracoesDashboard() {
    if (!configuracoesSistema.ranking_vendas) {
        // Ocultar gráficos de ranking
        const rankingCharts = document.querySelectorAll('[data-chart="ranking"]');
        rankingCharts.forEach(el => {
            el.style.display = 'none';
        });
    }
    
    if (!configuracoesSistema.alertas_vendas) {
        // Ocultar alertas de vendas
        const alertaVendasElements = document.querySelectorAll('[data-alerta="vendas"]');
        alertaVendasElements.forEach(el => {
            el.style.display = 'none';
        });
    }
    
    if (!configuracoesSistema.relatorios_semanais) {
        // Ocultar relatórios semanais
        const relatorioElements = document.querySelectorAll('[data-relatorio="semanal"]');
        relatorioElements.forEach(el => {
            el.style.display = 'none';
        });
    }
}

// Aplicar configurações específicas do vendedor
function aplicarConfiguracoesVendedor() {
    if (!configuracoesSistema.visualizacao_dados) {
        // Limitar visualização de dados
        const dadosCompletosElements = document.querySelectorAll('[data-visualizacao="completa"]');
        dadosCompletosElements.forEach(el => {
            el.style.display = 'none';
        });
    }
    
    if (!configuracoesSistema.ranking_vendas) {
        // Ocultar ranking de vendas
        const rankingElements = document.querySelectorAll('[data-secao="ranking"]');
        rankingElements.forEach(el => {
            el.style.display = 'none';
        });
    }
}

// Aplicar configurações específicas do administrador
function aplicarConfiguracoesAdministrador() {
    if (!configuracoesSistema.alertas_colaboradores) {
        // Ocultar alertas de colaboradores
        const alertaColaboradoresElements = document.querySelectorAll('[data-alerta="colaboradores"]');
        alertaColaboradoresElements.forEach(el => {
            el.style.display = 'none';
        });
    }
    
    if (!configuracoesSistema.log_atividades) {
        // Ocultar logs de atividades
        const logElements = document.querySelectorAll('[data-log="atividades"]');
        logElements.forEach(el => {
            el.style.display = 'none';
        });
    }
}

// Aplicar configurações gerais
function aplicarConfiguracoesGerais() {
    // Configurações de notificações
    if (!configuracoesSistema.notificacoes_email) {
        // Desabilitar notificações por email
        window.notificacoesEmail = false;
    }
    
    if (!configuracoesSistema.notificacoes_push) {
        // Desabilitar notificações push
        window.notificacoesPush = false;
    }
    
    // Configurações de sessão
    if (configuracoesSistema.sessao_automatica) {
        // Configurar tempo de sessão
        const tempoSessao = configuracoesSistema.tempo_sessao * 60 * 1000; // Converter para milissegundos
        setTimeout(() => {
            // Mostrar aviso de sessão expirando
            if (window.Swal) {
                Swal.fire({
                    title: 'Sessão Expirando',
                    text: 'Sua sessão irá expirar em breve. Deseja continuar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Continuar',
                    cancelButtonText: 'Sair'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Renovar sessão
                        renovarSessao();
                    } else {
                        // Fazer logout
                        window.location.href = '/logout.php';
                    }
                });
            }
        }, tempoSessao - 60000); // 1 minuto antes de expirar
    }
}

// Renovar sessão
async function renovarSessao() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/renovar_sessao.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        if (response.ok) {
            // Sessão renovada com sucesso
        }
    } catch (error) {
        console.error('Erro ao renovar sessão:', error);
    }
}

// Função para verificar se uma funcionalidade está habilitada
function funcionalidadeHabilitada(funcionalidade) {
    return configuracoesSistema && configuracoesSistema[funcionalidade] === true;
}

// Função para obter configuração específica
function obterConfiguracao(chave) {
    return configuracoesSistema ? configuracoesSistema[chave] : null;
}

// Inicializar quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', function() {
    carregarConfiguracoesSistema();
});

// Exportar funções para uso global
window.configuracoesSistema = {
    carregar: carregarConfiguracoesSistema,
    aplicar: aplicarConfiguracoesNaPagina,
    habilitada: funcionalidadeHabilitada,
    obter: obterConfiguracao
};
