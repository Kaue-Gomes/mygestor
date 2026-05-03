// Sistema de Vendas com Múltiplas Formas de Pagamento

class VendaMultiploPagamento {
    constructor() {
        this.formasPagamento = {
            dinheiro: 0,
            pix: 0,
            troca: 0,
            financiamento: 0,
            cartao: 0
        };
        this.veiculoTroca = null;
        this.valorTotal = 0;
        this.init();
    }

    init() {
        this.criarInterface();
        this.inicializarEventos();
        this.atualizarCalculos();
    }

    criarInterface() {
        const container = document.getElementById('formasPagamentoContainer');
        if (!container) return;

        container.innerHTML = `
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>Formas de Pagamento
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Valor Total -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">💰 Valor Total da Venda</label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" id="valorTotalVenda" class="form-control form-control-lg" 
                                   step="0.01" min="0" placeholder="0,00" readonly>
                        </div>
                    </div>

                    <!-- Formas de Pagamento -->
                    <div class="row">
                        <!-- Dinheiro -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkDinheiro">
                                <label class="form-check-label" for="checkDinheiro">
                                    💵 Dinheiro
                                </label>
                            </div>
                            <div class="input-group mt-2" id="grupoDinheiro" style="display: none;">
                                <span class="input-group-text">R$</span>
                                <input type="number" id="valorDinheiro" class="form-control" step="0.01" min="0" placeholder="0,00">
                            </div>
                        </div>

                        <!-- PIX -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkPix">
                                <label class="form-check-label" for="checkPix">
                                    🧾 PIX
                                </label>
                            </div>
                            <div class="input-group mt-2" id="grupoPix" style="display: none;">
                                <span class="input-group-text">R$</span>
                                <input type="number" id="valorPix" class="form-control" step="0.01" min="0" placeholder="0,00">
                            </div>
                        </div>

                        <!-- Veículo de Troca -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkTroca">
                                <label class="form-check-label" for="checkTroca">
                                    🔄 Veículo de Troca
                                </label>
                            </div>
                            <div id="grupoTroca" style="display: none;">
                                <div class="input-group mt-2">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" id="valorTroca" class="form-control" step="0.01" min="0" placeholder="0,00">
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="btnDetalhesTroca">
                                    <i class="fas fa-plus me-1"></i>Adicionar Detalhes do Veículo
                                </button>
                            </div>
                        </div>

                        <!-- Financiamento -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkFinanciamento">
                                <label class="form-check-label" for="checkFinanciamento">
                                    🏦 Financiamento
                                </label>
                            </div>
                            <div id="grupoFinanciamento" style="display: none;">
                                <div class="input-group mt-2">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" id="valorFinanciamento" class="form-control" step="0.01" min="0" placeholder="0,00">
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="btnDetalhesFinanciamento">
                                    <i class="fas fa-plus me-1"></i>Detalhes do Financiamento
                                </button>
                            </div>
                        </div>

                        <!-- Cartão -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkCartao">
                                <label class="form-check-label" for="checkCartao">
                                    💳 Cartão
                                </label>
                            </div>
                            <div id="grupoCartao" style="display: none;">
                                <div class="input-group mt-2">
                                    <span class="input-group-text">R$</span>
                                    <input type="number" id="valorCartao" class="form-control" step="0.01" min="0" placeholder="0,00">
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="btnDetalhesCartao">
                                    <i class="fas fa-plus me-1"></i>Detalhes do Cartão
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Resumo dos Pagamentos -->
                    <div class="card bg-light mt-3">
                        <div class="card-body">
                            <h6 class="card-title">📊 Resumo dos Pagamentos</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Dinheiro:</span>
                                        <span id="resumoDinheiro">R$ 0,00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>PIX:</span>
                                        <span id="resumoPix">R$ 0,00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Troca:</span>
                                        <span id="resumoTroca">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Financiamento:</span>
                                        <span id="resumoFinanciamento">R$ 0,00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Cartão:</span>
                                        <span id="resumoCartao">R$ 0,00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total:</span>
                                        <span id="resumoTotal">R$ 0,00</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Valor da Venda:</span>
                                        <span id="resumoValorVenda">R$ 0,00</span>
                                    </div>
                                    <div class="d-flex justify-content-between" id="resumoDiferenca" style="display: none;">
                                        <span>Diferença:</span>
                                        <span id="valorDiferenca" class="text-danger">R$ 0,00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Veículo de Troca -->
            <div class="modal fade" id="modalVeiculoTroca" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">🚗 Detalhes do Veículo de Troca</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Marca *</label>
                                    <input type="text" id="trocaMarca" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Modelo *</label>
                                    <input type="text" id="trocaModelo" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ano *</label>
                                    <input type="number" id="trocaAno" class="form-control" min="1900" max="2030" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Placa</label>
                                    <input type="text" id="trocaPlaca" class="form-control" placeholder="ABC-1234">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quilometragem</label>
                                    <input type="number" id="trocaKm" class="form-control" min="0" placeholder="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Cor</label>
                                    <input type="text" id="trocaCor" class="form-control" placeholder="Ex: Preto">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Observações</label>
                                    <textarea id="trocaObservacoes" class="form-control" rows="3" 
                                              placeholder="Descreva o estado do veículo, documentos, etc."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" id="btnSalvarTroca">Salvar Veículo</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Financiamento -->
            <div class="modal fade" id="modalFinanciamento" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">🏦 Detalhes do Financiamento</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Valor Financiado</label>
                                <input type="number" id="finValorFinanciado" class="form-control" step="0.01" min="0">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Número de Parcelas</label>
                                <input type="number" id="finParcelas" class="form-control" min="1" max="84">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Valor da Parcela</label>
                                <input type="number" id="finValorParcela" class="form-control" step="0.01" min="0">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Banco/Instituição</label>
                                <input type="text" id="finBanco" class="form-control" placeholder="Ex: Banco do Brasil">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Observações</label>
                                <textarea id="finObservacoes" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" id="btnSalvarFinanciamento">Salvar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Cartão -->
            <div class="modal fade" id="modalCartao" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">💳 Detalhes do Cartão</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Valor Total</label>
                                <input type="number" id="cartaoValorTotal" class="form-control" step="0.01" min="0">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Valor das Parcelas</label>
                                <input type="number" id="cartaoValorParcelas" class="form-control" step="0.01" min="0">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Quantidade de Vezes</label>
                                <input type="number" id="cartaoQuantidadeVezes" class="form-control" min="1" max="12">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary" id="btnSalvarCartao">Salvar</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    inicializarEventos() {
        // Checkboxes das formas de pagamento
        document.getElementById('checkDinheiro').addEventListener('change', (e) => this.toggleFormaPagamento('dinheiro', e.target.checked));
        document.getElementById('checkPix').addEventListener('change', (e) => this.toggleFormaPagamento('pix', e.target.checked));
        document.getElementById('checkTroca').addEventListener('change', (e) => this.toggleFormaPagamento('troca', e.target.checked));
        document.getElementById('checkFinanciamento').addEventListener('change', (e) => this.toggleFormaPagamento('financiamento', e.target.checked));
        document.getElementById('checkCartao').addEventListener('change', (e) => this.toggleFormaPagamento('cartao', e.target.checked));

        // Inputs de valores
        document.getElementById('valorDinheiro').addEventListener('input', (e) => this.atualizarValor('dinheiro', e.target.value));
        document.getElementById('valorPix').addEventListener('input', (e) => this.atualizarValor('pix', e.target.value));
        document.getElementById('valorTroca').addEventListener('input', (e) => this.atualizarValor('troca', e.target.value));
        document.getElementById('valorFinanciamento').addEventListener('input', (e) => this.atualizarValor('financiamento', e.target.value));
        document.getElementById('valorCartao').addEventListener('input', (e) => this.atualizarValor('cartao', e.target.value));

        // Botões de detalhes
        document.getElementById('btnDetalhesTroca').addEventListener('click', () => this.abrirModalTroca());
        document.getElementById('btnDetalhesFinanciamento').addEventListener('click', () => this.abrirModalFinanciamento());
        document.getElementById('btnDetalhesCartao').addEventListener('click', () => this.abrirModalCartao());

        // Botões dos modais
        document.getElementById('btnSalvarTroca').addEventListener('click', () => this.salvarVeiculoTroca());
        document.getElementById('btnSalvarFinanciamento').addEventListener('click', () => this.salvarFinanciamento());
        document.getElementById('btnSalvarCartao').addEventListener('click', () => this.salvarCartao());
    }

    toggleFormaPagamento(tipo, ativo) {
        const grupo = document.getElementById(`grupo${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`);
        if (ativo) {
            grupo.style.display = 'block';
        } else {
            grupo.style.display = 'none';
            this.formasPagamento[tipo] = 0;
            document.getElementById(`valor${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`).value = '';
            this.atualizarCalculos();
        }
    }

    atualizarValor(tipo, valor) {
        this.formasPagamento[tipo] = parseFloat(valor) || 0;
        this.atualizarCalculos();
    }

    atualizarCalculos() {
        const total = Object.values(this.formasPagamento).reduce((sum, valor) => sum + valor, 0);
        
        // Atualizar resumos
        document.getElementById('resumoDinheiro').textContent = this.formatarMoeda(this.formasPagamento.dinheiro);
        document.getElementById('resumoPix').textContent = this.formatarMoeda(this.formasPagamento.pix);
        document.getElementById('resumoTroca').textContent = this.formatarMoeda(this.formasPagamento.troca);
        document.getElementById('resumoFinanciamento').textContent = this.formatarMoeda(this.formasPagamento.financiamento);
        document.getElementById('resumoCartao').textContent = this.formatarMoeda(this.formasPagamento.cartao);
        document.getElementById('resumoTotal').textContent = this.formatarMoeda(total);
        document.getElementById('resumoValorVenda').textContent = this.formatarMoeda(this.valorTotal);

        // Verificar diferença
        const diferenca = total - this.valorTotal;
        const resumoDiferenca = document.getElementById('resumoDiferenca');
        const valorDiferenca = document.getElementById('valorDiferenca');

        if (Math.abs(diferenca) > 0.01) {
            resumoDiferenca.style.display = 'block';
            valorDiferenca.textContent = this.formatarMoeda(diferenca);
            valorDiferenca.className = diferenca > 0 ? 'text-success' : 'text-danger';
        } else {
            resumoDiferenca.style.display = 'none';
        }
    }

    formatarMoeda(valor) {
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(valor);
    }

    definirValorTotal(valor) {
        this.valorTotal = parseFloat(valor) || 0;
        document.getElementById('valorTotalVenda').value = this.valorTotal;
        this.atualizarCalculos();
    }

    abrirModalTroca() {
        const modal = new bootstrap.Modal(document.getElementById('modalVeiculoTroca'));
        modal.show();
    }

    abrirModalFinanciamento() {
        const modal = new bootstrap.Modal(document.getElementById('modalFinanciamento'));
        modal.show();
    }

    abrirModalCartao() {
        const modal = new bootstrap.Modal(document.getElementById('modalCartao'));
        modal.show();
    }

    salvarVeiculoTroca() {
        const marca = document.getElementById('trocaMarca').value.trim();
        const modelo = document.getElementById('trocaModelo').value.trim();
        const ano = document.getElementById('trocaAno').value;

        if (!marca || !modelo || !ano) {
            this.mostrarNotificacao('Preencha os campos obrigatórios do veículo de troca', 'warning');
            return;
        }

        this.veiculoTroca = {
            marca: marca,
            modelo: modelo,
            ano: parseInt(ano),
            placa: document.getElementById('trocaPlaca').value.trim(),
            km: document.getElementById('trocaKm').value ? parseInt(document.getElementById('trocaKm').value) : null,
            cor: document.getElementById('trocaCor').value.trim(),
            observacoes: document.getElementById('trocaObservacoes').value.trim()
        };

        bootstrap.Modal.getInstance(document.getElementById('modalVeiculoTroca')).hide();
        this.mostrarNotificacao('Veículo de troca salvo com sucesso!', 'success');
    }

    salvarFinanciamento() {
        this.dadosFinanciamento = {
            valor_financiado: parseFloat(document.getElementById('finValorFinanciado').value) || 0,
            parcelas: parseInt(document.getElementById('finParcelas').value) || 0,
            valor_parcela: parseFloat(document.getElementById('finValorParcela').value) || 0,
            banco: document.getElementById('finBanco').value.trim(),
            observacoes: document.getElementById('finObservacoes').value.trim()
        };

        bootstrap.Modal.getInstance(document.getElementById('modalFinanciamento')).hide();
        this.mostrarNotificacao('Dados do financiamento salvos!', 'success');
    }

    salvarCartao() {
        this.dadosCartao = {
            valor_total: parseFloat(document.getElementById('cartaoValorTotal').value) || 0,
            valor_parcelas: parseFloat(document.getElementById('cartaoValorParcelas').value) || 0,
            quantidade_vezes: parseInt(document.getElementById('cartaoQuantidadeVezes').value) || 0
        };

        bootstrap.Modal.getInstance(document.getElementById('modalCartao')).hide();
        this.mostrarNotificacao('Dados do cartão salvos!', 'success');
    }

    validarPagamento() {
        const total = Object.values(this.formasPagamento).reduce((sum, valor) => sum + valor, 0);
        const diferenca = Math.abs(total - this.valorTotal);

        if (diferenca > 0.01) {
            this.mostrarNotificacao('A soma dos valores deve ser igual ao valor total da venda', 'warning');
            return false;
        }

        return true;
    }

    obterDadosPagamento() {
        return {
            formas_pagamento: this.formasPagamento,
            veiculo_troca: this.veiculoTroca,
            dados_financiamento: this.dadosFinanciamento,
            dados_cartao: this.dadosCartao,
            valor_total: this.valorTotal
        };
    }

    mostrarNotificacao(mensagem, tipo = 'info') {
        Swal.fire({
            title: mensagem,
            icon: tipo,
            timer: 3000,
            showConfirmButton: false
        });
    }

    limparFormulario() {
        // Limpar checkboxes
        ['dinheiro', 'pix', 'troca', 'financiamento', 'cartao'].forEach(tipo => {
            document.getElementById(`check${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`).checked = false;
            this.toggleFormaPagamento(tipo, false);
        });

        // Limpar valores
        this.formasPagamento = {
            dinheiro: 0,
            pix: 0,
            troca: 0,
            financiamento: 0,
            cartao: 0
        };

        this.veiculoTroca = null;
        this.dadosFinanciamento = null;
        this.dadosCartao = null;

        this.atualizarCalculos();
    }
}

// Função global para inicializar o sistema
window.inicializarVendaMultiploPagamento = function() {
    return new VendaMultiploPagamento();
};
