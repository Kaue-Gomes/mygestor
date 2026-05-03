// graficosDashboard.js

import filtroDashboard from './filtroDashboard.js';

let salesChart = null;
let trafficChart = null;

function carregarGraficos(periodo, agrupamento) {
    fetch(`https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/grafico_vendas.php?periodo=${periodo}&agrupamento=${agrupamento}`)
        .then(res => res.json())
        .then(data => {
            // Gráfico de vendas
            const vendasConfig = {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Vendas (R$)',
                        data: data.valores,
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#0d6efd',
                        pointBorderColor: '#fff',
                        pointRadius: 4,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(0, 0, 0, 0.7)',
                            padding: 10,
                            cornerRadius: 4,
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            callbacks: {
                                label: function (context) {
                                    return 'R$ ' + context.parsed.y.toLocaleString('pt-BR');
                                }
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: {
                                callback: function (value) {
                                    return 'R$ ' + (value >= 1000 ? (value / 1000) + 'k' : value);
                                }
                            }
                        }
                    }
                }
            };
            if (salesChart) salesChart.destroy();
            const ctxSales = document.getElementById('salesChart').getContext('2d');
            salesChart = new Chart(ctxSales, vendasConfig);

            // Gráfico de formas de pagamento
            const formas = data.formas_pagamento || {};
            const pagtoLabels = ['Financiado', 'Dinheiro', 'Cartão', 'Pix'];
            const pagtoCores = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384'];
            const pagtoValores = pagtoLabels.map(label => formas[label] || 0);
            const pagtoConfig = {
                type: 'doughnut',
                data: {
                    labels: pagtoLabels,
                    datasets: [{
                        data: pagtoValores,
                        backgroundColor: pagtoCores,
                        borderWidth: 0,
                        hoverOffset: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.7)',
                            padding: 10,
                            cornerRadius: 4,
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            callbacks: {
                                label: function (context) {
                                    const valor = context.parsed;
                                    const total = context.chart._metasets[0].total;
                                    const porcentagem = total > 0 ? ((valor / total) * 100).toFixed(1) : 0;
                                    return `${context.label}: ${porcentagem}% (R$ ${valor.toLocaleString('pt-BR')})`;
                                }
                            }
                        }
                    }
                }
            };
            if (trafficChart) trafficChart.destroy();
            const ctxTraffic = document.getElementById('trafficChart').getContext('2d');
            trafficChart = new Chart(ctxTraffic, pagtoConfig);
        })
        .catch(err => {
            console.error('Erro ao carregar os gráficos:', err);
        });
}

export function inicializarGraficosDashboard() {
    // Atualiza ao mudar filtro
    filtroDashboard.onChange((periodo, agrupamento) => {
        carregarGraficos(periodo, agrupamento);
    });
    // Inicial
    carregarGraficos(filtroDashboard.getPeriodo(), filtroDashboard.getAgrupamento());
} 
