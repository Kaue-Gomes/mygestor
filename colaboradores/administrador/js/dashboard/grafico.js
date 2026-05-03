document.addEventListener('DOMContentLoaded', function () {
    

    async function carregarDadosGraficos(filtro = 'mes') {
        const url = `https://mygestorexample.codesky.com.br/back/administrador/dashboard/get_dados_graficos.php?&filtro=${filtro}`;
        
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

    carregarDadosGraficos();
});
