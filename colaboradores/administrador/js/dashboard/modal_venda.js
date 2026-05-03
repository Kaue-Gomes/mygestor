document.addEventListener('DOMContentLoaded', () => {
    const modal = new bootstrap.Modal(document.getElementById('modalVenda'));
    const btnOpenModal = document.getElementById('btnAbrirModal');

    if (btnOpenModal) {
        btnOpenModal.onclick = () => {
            modal.show();
            carregarDados();
            inicializarPesquisas();
        };
    }

    // Limpar campos quando o modal for fechado
    const modalElement = document.getElementById('modalVenda');
    if (modalElement) {
        modalElement.addEventListener('hidden.bs.modal', function() {
            limparCampos();
        });
    }

    function limparCampos() {
        const pesquisaCliente = document.getElementById('pesquisaCliente');
        const pesquisaVeiculo = document.getElementById('pesquisaVeiculo');
        const resultadosClientes = document.getElementById('resultadosClientes');
        const resultadosVeiculos = document.getElementById('resultadosVeiculos');
        const previewVeiculo = document.getElementById('previewVeiculo');
        
        if (pesquisaCliente) pesquisaCliente.value = '';
        if (pesquisaVeiculo) pesquisaVeiculo.value = '';
        if (resultadosClientes) resultadosClientes.style.display = 'none';
        if (resultadosVeiculos) resultadosVeiculos.style.display = 'none';
        if (previewVeiculo) previewVeiculo.style.display = 'none';
    }

    // Inicializar funcionalidades de pesquisa
    function inicializarPesquisas() {
        inicializarPesquisaClientes();
        inicializarPesquisaVeiculos();
        
        // Fechar resultados ao clicar fora
        document.addEventListener('click', function(e) {
            const resultadosClientes = document.getElementById('resultadosClientes');
            const resultadosVeiculos = document.getElementById('resultadosVeiculos');
            const pesquisaCliente = document.getElementById('pesquisaCliente');
            const pesquisaVeiculo = document.getElementById('pesquisaVeiculo');
            
            if (resultadosClientes && !pesquisaCliente.contains(e.target) && !resultadosClientes.contains(e.target)) {
                resultadosClientes.style.display = 'none';
            }
            
            if (resultadosVeiculos && !pesquisaVeiculo.contains(e.target) && !resultadosVeiculos.contains(e.target)) {
                resultadosVeiculos.style.display = 'none';
            }
        });
    }

    async function carregarDados() {
        try {
            const resposta = await fetch('https://mygestorexample.codesky.com.br/back/administrador/dashboard/add_vendas.php');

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
                const resposta = await fetch('https://mygestorexample.codesky.com.br/back/administrador/dashboard/add_vendas.php', {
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

    // Pesquisa de clientes
    function inicializarPesquisaClientes() {
        const pesquisaCliente = document.getElementById('pesquisaCliente');
        const btnPesquisarCliente = document.getElementById('btnPesquisarCliente');
        const resultadosClientes = document.getElementById('resultadosClientes');
        const selectCliente = document.getElementById('cliente');
        
        if (pesquisaCliente) {
            pesquisaCliente.addEventListener('input', function() {
                const termo = this.value.trim();
                if (termo.length >= 2) {
                    pesquisarClientes(termo);
                } else {
                    resultadosClientes.style.display = 'none';
                }
            });
            
            pesquisaCliente.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const termo = this.value.trim();
                    if (termo.length >= 2) {
                        pesquisarClientes(termo);
                    }
                }
            });
        }
        
        if (btnPesquisarCliente) {
            btnPesquisarCliente.addEventListener('click', function() {
                const termo = pesquisaCliente.value.trim();
                if (termo.length >= 2) {
                    pesquisarClientes(termo);
                }
            });
        }
    }

    // Pesquisa de veículos
    function inicializarPesquisaVeiculos() {
        const pesquisaVeiculo = document.getElementById('pesquisaVeiculo');
        const btnPesquisarVeiculo = document.getElementById('btnPesquisarVeiculo');
        const resultadosVeiculos = document.getElementById('resultadosVeiculos');
        const selectVeiculo = document.getElementById('veiculo');
        
        if (pesquisaVeiculo) {
            pesquisaVeiculo.addEventListener('input', function() {
                const termo = this.value.trim();
                if (termo.length >= 2) {
                    pesquisarVeiculos(termo);
                } else {
                    resultadosVeiculos.style.display = 'none';
                }
            });
            
            pesquisaVeiculo.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const termo = this.value.trim();
                    if (termo.length >= 2) {
                        pesquisarVeiculos(termo);
                    }
                }
            });
        }
        
        if (btnPesquisarVeiculo) {
            btnPesquisarVeiculo.addEventListener('click', function() {
                const termo = pesquisaVeiculo.value.trim();
                if (termo.length >= 2) {
                    pesquisarVeiculos(termo);
                }
            });
        }
    }

    // Função para pesquisar clientes
    async function pesquisarClientes(termo) {
        try {
            const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/dashboard/buscar_clientes.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ termo: termo })
            });
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const data = await response.json();
            const resultadosClientes = document.getElementById('resultadosClientes');
            
            if (!resultadosClientes) {
                console.error('Elemento resultadosClientes não encontrado');
                return;
            }
            

            
            if (data.success && data.clientes.length > 0) {
                resultadosClientes.innerHTML = '';
                data.clientes.forEach(cliente => {
                    const item = document.createElement('a');
                    item.href = '#';
                    item.className = 'list-group-item list-group-item-action';
                    item.innerHTML = `
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">${cliente.nome}</h6>
                            <small>${cliente.telefone || 'Sem telefone'}</small>
                        </div>
                        <p class="mb-1">${cliente.email || 'Sem email'}</p>
                    `;
                    
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        document.getElementById('cliente').value = cliente.id;
                        document.getElementById('pesquisaCliente').value = cliente.nome;
                        resultadosClientes.style.display = 'none';
                    });
                    
                    resultadosClientes.appendChild(item);
                });
                
                resultadosClientes.style.display = 'block';
            } else {
                resultadosClientes.innerHTML = '<div class="list-group-item text-muted">Nenhum cliente encontrado</div>';
                resultadosClientes.style.display = 'block';
            }
        } catch (error) {
            console.error('Erro ao pesquisar clientes:', error);
        }
    }

    // Função para pesquisar veículos
    async function pesquisarVeiculos(termo) {
        try {
            const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/dashboard/buscar_veiculos.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ termo: termo })
            });
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const data = await response.json();
            const resultadosVeiculos = document.getElementById('resultadosVeiculos');
            
            if (!resultadosVeiculos) {
                console.error('Elemento resultadosVeiculos não encontrado');
                return;
            }
            

            
            if (data.success && data.veiculos.length > 0) {
                resultadosVeiculos.innerHTML = '';
                data.veiculos.forEach(veiculo => {
                    const item = document.createElement('a');
                    item.href = '#';
                    item.className = 'list-group-item list-group-item-action';
                    
                    const fotoSrc = veiculo.foto && veiculo.foto.trim() !== '' ? veiculo.foto : '../../assets/img/sem-foto.jpg';
                    
                    item.innerHTML = `
                        <div class="d-flex align-items-center">
                            <img src="${fotoSrc}" alt="${veiculo.modelo}" class="me-3" style="width: 50px; height: 40px; object-fit: cover; border-radius: 4px;" onerror="this.src='../../assets/img/sem-foto.jpg'">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">${veiculo.marca} ${veiculo.modelo}</h6>
                                <small class="text-muted">${veiculo.ano} • ${veiculo.placa} • R$ ${parseFloat(veiculo.valor_venda).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</small>
                            </div>
                        </div>
                    `;
                    
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        document.getElementById('veiculo').value = veiculo.id;
                        document.getElementById('pesquisaVeiculo').value = `${veiculo.marca} ${veiculo.modelo}`;
                        resultadosVeiculos.style.display = 'none';
                        
                        // Mostrar preview do veículo
                        mostrarPreviewVeiculo(veiculo);
                    });
                    
                    resultadosVeiculos.appendChild(item);
                });
                
                resultadosVeiculos.style.display = 'block';
            } else {
                resultadosVeiculos.innerHTML = '<div class="list-group-item text-muted">Nenhum veículo encontrado</div>';
                resultadosVeiculos.style.display = 'block';
            }
        } catch (error) {
            console.error('Erro ao pesquisar veículos:', error);
        }
    }

    // Função para mostrar preview do veículo
    function mostrarPreviewVeiculo(veiculo) {
        const previewVeiculo = document.getElementById('previewVeiculo');
        const fotoVeiculo = document.getElementById('fotoVeiculo');
        const infoVeiculo = document.getElementById('infoVeiculo');
        const detalhesVeiculo = document.getElementById('detalhesVeiculo');
        
        const fotoSrc = veiculo.foto && veiculo.foto.trim() !== '' ? veiculo.foto : '../../assets/img/sem-foto.jpg';
        
        fotoVeiculo.src = fotoSrc;
        fotoVeiculo.onerror = function() {
            this.src = '../../assets/img/sem-foto.jpg';
        };
        
        infoVeiculo.textContent = `${veiculo.marca} ${veiculo.modelo}`;
        detalhesVeiculo.textContent = `${veiculo.ano} • ${veiculo.cor} • ${veiculo.km} km • R$ ${parseFloat(veiculo.valor_venda).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`;
        
        previewVeiculo.style.display = 'block';
    }
});
