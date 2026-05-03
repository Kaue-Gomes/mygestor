document.addEventListener('DOMContentLoaded', function () {
    // =====================================
    // CONFIGURAÇÕES E VARIÁVEIS GLOBAIS
    // =====================================
    
 
    // =====================================
    // UTILITÁRIOS DE FORMATAÇÃO
    // =====================================
    
    const formatadores = {
        data: function(data) {
            try {
                const d = new Date(data);
                return isNaN(d.getTime()) ? 'Data inválida' : d.toLocaleDateString('pt-BR');
            } catch {
                return 'Data inválida';
            }
        },

        valor: function(valor) {
            try {
                return valor ? parseFloat(valor).toFixed(2).replace('.', ',') : '0,00';
            } catch {
                return '0,00';
            }
        }
    };

    // =====================================
    // CONFIGURAÇÕES DE ESTILO
    // =====================================
    
    const estilos = {
        status: {
            cores: {
                'concluída': '#28a745', 
                'em andamento': '#fd7e14',
                'cancelada': '#dc3545',
                'pendente': '#6c757d'
            },
            fundos: {
                'concluída': '#d4edda',
                'em andamento': '#fff3cd',
                'cancelada': '#f8d7da',
                'pendente': '#e2e3e5'
            }
        },

        obterEstiloStatus: function(status) {
            const statusLower = status?.toLowerCase() || '';
            return `
                color: ${this.status.cores[statusLower] || '#000'};
                background-color: ${this.status.fundos[statusLower] || '#f8f9fa'};
                padding: 6px 12px;
                border-radius: 20px;
                font-weight: 600;
                font-size: 0.85em;
                display: inline-block;
            `;
        }
    };

    // =====================================
    // LÓGICA DE NEGÓCIO
    // =====================================
    const pagamento = {
    determinarTipo: function(venda) {
        if (!venda?.pagamento) return 'Não informado';
        
        const { pagamento: pg } = venda;

        // Verifica cartão
        if (pg.cartao && (pg.cartao.valor_total !== null || pg.cartao.valor_parcelas !== null)) {
            return 'Cartão';
        }

        // Verifica financiamento
        if (pg.financiamento && (pg.financiamento.valor_total !== null || pg.financiamento.valor_parcelas !== null)) {
            return 'Financiamento';
        }

        // Verifica PIX e dinheiro com conversão para número
        if (Number(pg.pix) === 1) return 'Pix';
        if (Number(pg.dinheiro) === 1) return 'Dinheiro';

        return 'Não informado';
    },

    gerarConteudo: function(tipo, dadosPagamento, valorVenda) {
        const templates = {
            'Cartão': () => `
                <div class="col-md-6">
                    <small class="d-block">Valor Total</small>
                    <strong>R$ ${formatadores.valor(dadosPagamento.cartao?.valor_total)}</strong>
                </div>
                <div class="col-md-6">
                    <small class="d-block">Parcelas</small>
                    <strong>${dadosPagamento.cartao?.quantidade_vezes || '0'}x de R$ ${formatadores.valor(dadosPagamento.cartao?.valor_parcelas)}</strong>
                </div>
            `,
            
            'Financiamento': () => `
                <div class="col-md-6">
                    <small class="d-block">Banco</small>
                    <strong>${dadosPagamento.financiamento?.banco || 'Não informado'}</strong>
                </div>
                <div class="col-md-6">
                    <small class="d-block">Valor Total</small>
                    <strong>R$ ${formatadores.valor(dadosPagamento.financiamento?.valor_total)}</strong>
                </div>
                <div class="col-md-6">
                    <small class="d-block">Parcelas</small>
                    <strong>${dadosPagamento.financiamento?.quantidade_vezes || '0'}x de R$ ${formatadores.valor(dadosPagamento.financiamento?.valor_parcelas)}</strong>
                </div>
            `,
            
            'Pix': () => `
                <div class="col-12">
                    <small class="d-block">Valor Total</small>
                    <strong>R$ ${formatadores.valor(valorVenda)}</strong>
                </div>
            `,
            
            'Dinheiro': () => `
                <div class="col-12">
                    <small class="d-block">Valor Total</small>
                    <strong>R$ ${formatadores.valor(valorVenda)}</strong>
                </div>
            `
        };

        return templates[tipo] ? templates[tipo]() : '';
    }
};

    // =====================================
    // TEMPLATES HTML
    // =====================================
    
    const templates = {
        veiculoFoto: function(foto) {
            return foto ? 
                `<div class="text-center mb-4">
                    <img src="${foto}" class="img-fluid rounded shadow-sm" alt="Foto do Veículo" 
                         style="max-height: 200px; border-radius: 12px; object-fit: cover;">
                </div>` :
                `<div class="text-center mb-4 p-4" style="background: #f8f9fa; border-radius: 12px; border: 2px dashed #dee2e6;">
                    <i class="fas fa-camera fa-2x mb-2"></i>
                    <p class="mb-0">Foto não disponível</p>
                </div>`;
        },

        observacoes: function(comentario) {
            return comentario?.trim() ? `
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-transparent border-0 pt-4 pb-0">
                                <h5 class="card-title mb-0" style="color: #495057; font-weight: 600;">
                                    <i class="fas fa-comment-alt me-2" style="color: #fd7e14;"></i>Observações
                                </h5>
                            </div>
                            <div class="card-body pt-3">
                                <div class="p-3" style="background: #fff3cd; border-radius: 10px; border-left: 4px solid #fd7e14;">
                                    <p class="mb-0" style="color: #856404; line-height: 1.6;">${comentario}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            ` : '';
        },

        modalCompleto: function(venda, tipoPagamento) {
            const statusStyle = estilos.obterEstiloStatus(venda.status);
            const conteudoPagamento = pagamento.gerarConteudo(tipoPagamento, venda.pagamento, venda.valor);
            
            return `
                <div class="container-fluid p-0">
                    <!-- Cabeçalho -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center p-3" 
                                 style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; color: white;">
                                <div>
                                    <h4 class="mb-1"><i class="fas fa-receipt me-2 text-muted"></i>Detalhes da Venda</h4>
                                    <p class="mb-0" style="opacity: 0.9;">Data: ${formatadores.data(venda.data_venda)}</p>
                                </div>
                                <div class="text-end">
                                    <div style="${statusStyle}">${venda.status || 'Não informado'}</div>
                                    <h3 class="mb-0 mt-2" style="color: white; font-weight: 700;">R$ ${formatadores.valor(venda.valor)}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Conteúdo Principal -->
                    <div class="row g-4">
                        <!-- Informações do Veículo -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                                <div class="card-header bg-transparent border-0 pt-4 pb-0">
                                    <h5 class="card-title mb-0" style="color: #495057; font-weight: 600;">
                                        <i class="fas fa-car me-2" style="color: #007bff;"></i>Informações do Veículo
                                    </h5>
                                </div>
                                <div class="card-body pt-3">
                                    ${this.veiculoFoto(venda.veiculo_foto)}
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #007bff; color:black">
                                                <div class="row g-2">
                                                    <div class="col-sm-6"><small class="d-block">Modelo</small><strong>${venda.veiculo_modelo || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">Categoria</small><strong>${venda.veiculo_categoria || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">Combustível</small><strong>${venda.veiculo_combustivel || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">Ano</small><strong>${venda.veiculo_ano || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">Quilometragem</small><strong>${venda.veiculo_km || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">Cor</small><strong>${venda.veiculo_cor || 'Não informado'}</strong></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dados do Cliente -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                                <div class="card-header bg-transparent border-0 pt-4 pb-0">
                                    <h5 class="card-title mb-0" style="color: #495057; font-weight: 600;">
                                        <i class="fas fa-user me-2" style="color: #28a745;"></i>Dados do Cliente
                                    </h5>
                                </div>
                                <div class="card-body pt-3">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #28a745; color:black;">
                                                <div class="row g-2">
                                                    <div class="col-12"><small class="d-block">Nome Completo</small><strong style="font-size: 1.1em;">${venda.cliente_nome || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">E-mail</small><strong>${venda.cliente_email || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">Telefone</small><strong>${venda.cliente_numero || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">CPF</small><strong>${venda.cliente_cpf || 'Não informado'}</strong></div>
                                                    <div class="col-sm-6"><small class="d-block">RG</small><strong>${venda.cliente_rg || 'Não informado'}</strong></div>
                                                    <div class="col-12"><small class="d-block">Como nos conheceu</small><strong>${venda.cliente_conheceu || 'Não informado'}</strong></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informações de Pagamento -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                                <div class="card-header bg-transparent border-0 pt-4 pb-0">
                                    <h5 class="card-title mb-0" style="color: #495057; font-weight: 600;">
                                        <i class="fas fa-credit-card me-2" style="color: #6f42c1;"></i>Informações de Pagamento
                                    </h5>
                                </div>
                                <div class="card-body pt-3">
                                    <div class="p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid #6f42c1;color:black;">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <small class="d-block">Forma de Pagamento</small>
                                                <strong style="font-size: 1.1em;">${tipoPagamento}</strong>
                                            </div>
                                            ${conteudoPagamento}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    ${this.observacoes(venda.comentario)}
                </div>
            `;
        }
    };

    // =====================================
    // SERVIÇOS DE API
    // =====================================
    
    const api = {
        async buscarDetalhesVenda(vendaId) {
            const url = `https://mygestorexample.codesky.com.br/back/administrador/dashboard/venda_unica_detalhe.php?venda_id=${vendaId}`;
            
            const response = await fetch(url);
            
            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }

            const data = await response.json();
            
            if (!data.success || !data.data || data.data.length === 0) {
                throw new Error(data.message || 'Nenhum dado retornado para esta venda.');
            }

            return data.data[0];
        }
    };

    // =====================================
    // GERENCIAMENTO DE UI
    // =====================================
    
    const ui = {
        mostrarCarregamento(botao) {
            const originalHtml = botao.innerHTML;
            botao.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            botao.disabled = true;
            return originalHtml;
        },

        restaurarBotao(botao, originalHtml) {
            botao.innerHTML = originalHtml;
            botao.disabled = false;
        },

        async mostrarErro(error, vendaId) {
            await Swal.fire({
                icon: 'error',
                title: 'Erro ao carregar dados',
                html: `
                    <div style="text-align:left;">
                        <p><strong>Mensagem:</strong> ${error.message || 'Erro desconhecido'}</p>
                        <details>
                            <summary>Detalhes técnicos</summary>
                            <pre style="white-space: pre-wrap; background: #f8f9fa; padding: 10px; border-radius: 5px;">
${JSON.stringify({
    error: error.toString(),
    message: error.message,
    stack: error.stack,
    vendaId: vendaId
}, null, 2)}
                            </pre>
                        </details>
                    </div>
                `,
                confirmButtonText: 'Entendi'
            });
        },

        abrirModal(conteudo) {
    const conteudoModal = document.getElementById('conteudoModal');
    const modalElement = document.getElementById('modalDetalhes');

    if (!conteudoModal) {
        throw new Error('#conteudoModal não encontrado no DOM.');
    }

    if (!modalElement) {
        throw new Error('#modalDetalhes não encontrado no DOM.');
    }

    // Limpar resíduos anteriores de modais (principal causa do bug da tela cinza)
    document.body.classList.remove('modal-open');
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.body.style = '';

    conteudoModal.innerHTML = conteudo;

    const modal = new bootstrap.Modal(modalElement, { backdrop: 'static', keyboard: true });
    modal.show();

    // Garante que ao fechar, a tela volte ao normal
    modalElement.addEventListener('hidden.bs.modal', () => {
        document.body.classList.remove('modal-open');
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.style = '';
    }, { once: true });
}

    };

    // =====================================
    // CONTROLADOR PRINCIPAL
    // =====================================
    
    const controlador = {
        async processarDetalhesVenda(vendaId, botao) {
            const originalHtml = ui.mostrarCarregamento(botao);

            try {
                const venda = await api.buscarDetalhesVenda(vendaId);
                const tipoPagamento = pagamento.determinarTipo(venda);
                const conteudo = templates.modalCompleto(venda, tipoPagamento);
                
                ui.abrirModal(conteudo);
                
            } catch (error) {
                console.error('Erro ao carregar detalhes da venda:', error);
                await ui.mostrarErro(error, vendaId);
            } finally {
                ui.restaurarBotao(botao, originalHtml);
            }
        }
    };

    // =====================================
    // EVENT LISTENERS
    // =====================================
    
    document.addEventListener('click', async function (e) {
        const btnVerDetalhes = e.target.closest('.btn-ver-detalhes');
        if (!btnVerDetalhes) return;

        const vendaId = btnVerDetalhes.getAttribute('data-venda-id');
        if (!vendaId) {
            Swal.fire('Erro', 'ID da venda não encontrado.', 'error');
            return;
        }

        await controlador.processarDetalhesVenda(vendaId, btnVerDetalhes);
    });
});
