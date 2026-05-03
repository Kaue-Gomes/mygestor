document.addEventListener('DOMContentLoaded', () => {
    const modal = new bootstrap.Modal(document.getElementById('modalVenda'));
    const btnOpenModal = document.getElementById('btnAbrirModal');

    if (btnOpenModal) {
        btnOpenModal.onclick = () => {
            modal.show();
            carregarDados();
        };
    }

    async function carregarDados() {
        try {
            const resposta = await fetch('https://mygestorexample.codesky.com.br/back/vendedor/add_vendas.php');

            if (!resposta.ok) throw new Error(`HTTP error! Status: ${resposta.status}`);

            const dados = await resposta.json();

            if (dados.status !== 'success') {
                console.error('Erro do backend:', dados);
                alert('Erro no carregamento: ' + dados.message);
                return;
            }

            preencherSelect('cliente', dados.clientes, 'id_cliente', 'nome_cliente');
            preencherSelect('veiculo', dados.veiculos, 'id_veiculo', 'modelo');
            preencherSelect('vendedor', dados.vendedores, 'id_vendedor', 'nome_vendedor');

        } catch (error) {
            console.error('Erro na requisição (carregarDados):', error);
            alert('Erro ao carregar dados: ' + error);
        }
    }

    function preencherSelect(id, dados, idCampo, nomeCampo) {
        const select = document.getElementById(id);
        if (select) {
            const firstOption = select.querySelector('option');
            select.innerHTML = '';
            if (firstOption) {
                select.appendChild(firstOption);
            } else {
                select.innerHTML = '<option value="">Selecione</option>';
            }

            dados.forEach(item => {
                const option = document.createElement('option');
                option.value = item[idCampo];
                option.textContent = item[nomeCampo];
                select.appendChild(option);
            });
        }
    }

    const tipoPagamento = document.getElementById('tipo_pagamento');
    const financiamentoDiv = document.getElementById('financiamentoCampos');
    const cartaoDiv = document.getElementById('cartaoCampos');

    if (tipoPagamento) {
        tipoPagamento.addEventListener('change', function () {
            if (financiamentoDiv) financiamentoDiv.style.display = 'none';
            if (cartaoDiv) cartaoDiv.style.display = 'none';

            if (this.value === 'Financiamento' && financiamentoDiv) {
                financiamentoDiv.style.display = 'block';
            } else if (this.value === 'Cartão' && cartaoDiv) {
                cartaoDiv.style.display = 'block';
            }
        });
    }

    const form = document.getElementById('formVenda');
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Salvando...';

            const dados = {
                cliente: document.getElementById('cliente').value,
                vendedor: document.getElementById('vendedor').value,
                veiculo: document.getElementById('veiculo').value,
                tipo_pagamento: document.getElementById('tipo_pagamento').value,
                data_venda: this.data_venda.value,
                valor: this.valor.value,
                status: this.status.value
            };

            if (dados.tipo_pagamento === 'Financiamento') {
                dados.banco = document.getElementById('banco').value;
                dados.valor_total = document.getElementById('valor_total').value;
                dados.valor_parcelas = document.getElementById('valor_parcelas').value;
                dados.quantidade_vezes = document.getElementById('quantidade_vezes').value;
            } else if (dados.tipo_pagamento === 'Cartão') {
                dados.valor_total = document.getElementById('valor_total_cartao').value;
                dados.valor_parcelas = document.getElementById('valor_parcelas_cartao').value;
                dados.quantidade_vezes = document.getElementById('quantidade_vezes_cartao').value;
            }

            try {
                const resposta = await fetch('https://mygestorexample.codesky.com.br/back/vendedor/add_vendas.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dados)
                });

                if (!resposta.ok) throw new Error(`HTTP error! Status: ${resposta.status}`);

                const resultado = await resposta.json();

        

                if (resultado.status === 'success') {
                    alert('✅ Venda adicionada com sucesso!');
                    modal.hide();
                    this.reset();

                    if (financiamentoDiv) financiamentoDiv.style.display = 'none';
                    if (cartaoDiv) cartaoDiv.style.display = 'none';

                    // Atualiza a interface se funções existirem
                    if (typeof carregarVendas === 'function') carregarVendas();
                    if (typeof carregarDadosAnalises === 'function') carregarDadosAnalises();
                } else {
                    alert('❌ Erro: ' + resultado.message);
                }
            } catch (error) {
                console.error('Erro na requisição (submit):', error);
                alert('❌ Erro na requisição: ' + error);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }
});
