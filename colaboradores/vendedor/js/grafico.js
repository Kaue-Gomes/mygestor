document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const idCriptografado = urlParams.get('id');

    if (!idCriptografado) {
        return;
    }

    async function carregarDadosGraficos(filtro = 'mes') {
        const url = `https://mygestorexample.codesky.com.br/back/vendedor/get_dados_graficos.php?id=${encodeURIComponent(idCriptografado)}&filtro=${filtro}`;
        
        try {
            const response = await fetch(url);
            if (!response.ok) return;
            
            const data = await response.json();

            if (data.error) {
                return;
            }

            atualizarGraficos(data);
            atualizarMetas(data);
            atualizarResumo(data.resumo);
            atualizarRanking(data.ranking);

        } catch (error) {
            return;
        }
    }

    function atualizarGraficos(data) {
        try {
            // Gráfico de Vendas
            const ctxVendas = document.getElementById('vendasChart')?.getContext('2d');
            if (ctxVendas) {
                if (window.vendasChart instanceof Chart) {
                    window.vendasChart.destroy();
                }
                window.vendasChart = new Chart(ctxVendas, {
                    type: 'line',
                    data: {
                        labels: data.vendasPorMes?.labels || [],
                        datasets: [{
                            label: 'Vendas',
                            data: data.vendasPorMes?.dados || [],
                            fill: true,
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top' },
                            title: { display: true, text: 'Vendas no Período' }
                        }
                    }
                });
            }

            // Gráfico de Tipo de Veículo
            const ctxTipo = document.getElementById('tipoChart')?.getContext('2d');
            if (ctxTipo) {
                if (window.tipoChart instanceof Chart) {
                    window.tipoChart.destroy();
                }
                window.tipoChart = new Chart(ctxTipo, {
                    type: 'doughnut',
                    data: {
                        labels: data.vendasPorTipo?.labels || [],
                        datasets: [{
                            label: 'Vendas por Tipo',
                            data: data.vendasPorTipo?.dados || [],
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                                'rgba(75, 192, 192, 0.7)',
                                'rgba(153, 102, 255, 0.7)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' },
                            title: { display: true, text: 'Vendas por Tipo de Veículo' }
                        }
                    }
                });
            }

        } catch (error) {
            return;
        }
    }

    function atualizarMetas(data) {
        const { meta_vendas, meta_receita, vendas_atuais, receita_atual } = data.metas || {};

        if (
            meta_vendas == null || meta_receita == null ||
            vendas_atuais == null || receita_atual == null
        ) {
            return;
        }

        const percentualVendas = Math.min((vendas_atuais / meta_vendas) * 100, 100).toFixed(0);
        const percentualReceita = Math.min((receita_atual / meta_receita) * 100, 100).toFixed(0);

        const restanteVendas = Math.max(meta_vendas - vendas_atuais, 0);

        const progressoHtml = `
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-2">
                    <span>Meta de Vendas</span>
                    <span>${vendas_atuais} de ${meta_vendas} vendas</span>
                </div>
                <div class="progress mb-3">
                    <div class="progress-bar bg-success" style="width: ${percentualVendas}%">
                        ${percentualVendas}%
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-2">
                    <span>Meta de Receita</span>
                    <span>R$ ${receita_atual?.toLocaleString('pt-BR')} de R$ ${meta_receita?.toLocaleString('pt-BR')}</span>
                </div>
                <div class="progress mb-3">
                    <div class="progress-bar bg-info" style="width: ${percentualReceita}%">
                        ${percentualReceita}%
                    </div>
                </div>
            </div>
            <div class="text-center">
                <small class="${restanteVendas > 0 ? 'text-success' : 'text-primary'}">
                    <i class="fas ${restanteVendas > 0 ? 'fa-arrow-up' : 'fa-check-circle'} me-1"></i>
                    ${restanteVendas > 0 ? `Restam ${restanteVendas} vendas para bater a meta!` : 'Meta de vendas atingida! 🎉'}
                </small>
            </div>
        `;

        const progressoEl = document.getElementById('progressoMeta');
        if (progressoEl) {
            progressoEl.innerHTML = progressoHtml;
        }
    }

    function atualizarResumo(resumo) {
        if (!resumo) {
            return;
        }

        const totalVendasEl = document.getElementById('total-vendas');
        if (totalVendasEl) totalVendasEl.innerText = resumo.total_vendas ?? 0;

        const receitaGeradaEl = document.getElementById('receita-gerada');
        if (receitaGeradaEl) receitaGeradaEl.innerText = 'R$ ' + (resumo.receita_total?.toLocaleString('pt-BR') ?? '0,00');

        const metaPercentageEl = document.getElementById('meta-percentage');
        if (metaPercentageEl) metaPercentageEl.innerText = (resumo.porcentagem_meta_vendas ?? 0) + '%';

        const metaDetalheEl = document.getElementById('meta-detalhe');
        if (metaDetalheEl) metaDetalheEl.innerText = `${resumo.total_vendas ?? 0} de ${resumo.meta_vendas ?? 0} vendas`;

        const percentualVendasEl = document.getElementById('percentual-vendas');
        if (percentualVendasEl) percentualVendasEl.innerText = (resumo.porcentagem_meta_vendas ?? 0) + '%';

        const percentualReceitaEl = document.getElementById('percentual-receita');
        if (percentualReceitaEl) percentualReceitaEl.innerText = (resumo.porcentagem_meta_receita ?? 0) + '%';
    }

    function atualizarRanking(ranking) {
        if (!ranking || !Array.isArray(ranking)) {
            return;
        }

        const rankingContainer = document.getElementById('rankingVendedores');
        if (!rankingContainer) {
            return;
        }

        rankingContainer.innerHTML = `
            <div class="ranking-list"></div>
        `;

        const rankingList = rankingContainer.querySelector('.ranking-list');

        ranking.forEach((vendedor, index) => {
            const item = document.createElement('div');
            item.className = 'ranking-item d-flex justify-content-between align-items-center p-3 mb-2 rounded';
            
            let itemStyle = 'background-color: #f8f9fa;';
            let icon = '';
            let textClass = 'text-dark';
            
            if (index === 0) {
                itemStyle = 'background: linear-gradient(90deg, rgba(255,215,0,0.1) 0%, rgba(255,215,0,0.2) 100%);';
                icon = '<i class="fas fa-trophy text-warning me-2"></i>';
                textClass = 'text-warning fw-bold';
            } else if (index === 1) {
                itemStyle = 'background: linear-gradient(90deg, rgba(192,192,192,0.1) 0%, rgba(192,192,192,0.2) 100%);';
                icon = '<i class="fas fa-medal text-secondary me-2"></i>';
                textClass = 'text-secondary fw-bold';
            } else if (index === 2) {
                itemStyle = 'background: linear-gradient(90deg, rgba(205,127,50,0.1) 0%, rgba(205,127,50,0.2) 100%);';
                icon = '<i class="fas fa-medal text-danger me-2"></i>';
                textClass = 'text-danger fw-bold';
            } else {
                icon = `<span class="me-2" style="width: 24px; display: inline-block;">${index + 1}º</span>`;
            }

            item.setAttribute('style', itemStyle);

            item.innerHTML = `
                <div class="d-flex align-items-center">
                    ${icon}
                    <span class="${textClass}">${vendedor.nome}</span>
                </div>
                <div>
                    <span class="badge bg-primary rounded-pill">${vendedor.total_vendas} vendas</span>
                </div>
            `;

            rankingList.appendChild(item);
        });
    }

    // Controle de Filtro
    const select = document.querySelector('.form-select');
    select?.addEventListener('change', function () {
        let filtro = 'mes';
        const valor = this.value.trim().toLowerCase();

        if (['últimos 3 meses', 'ultimos 3 meses'].includes(valor)) {
            filtro = '3meses';
        } else if (valor === 'este ano') {
            filtro = 'ano';
        }

        carregarDadosGraficos(filtro);
    });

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
            const response = await fetch('https://mygestorexample.codesky.com.br/back/vendedor/buscar_clientes.php', {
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
            const response = await fetch('https://mygestorexample.codesky.com.br/back/vendedor/buscar_veiculos.php', {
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

    carregarDadosGraficos();
    inicializarPesquisaClientes();
    inicializarPesquisaVeiculos();
});
