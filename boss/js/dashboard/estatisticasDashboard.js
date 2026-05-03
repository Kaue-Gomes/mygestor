// estatisticasDashboard.js

import filtroDashboard from './filtroDashboard.js';

function carregarEstatisticas(periodo) {
    fetch(`https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/metrics.php?periodo=${periodo}`)
        .then(res => res.json())
        .then(data => {
            document.querySelector('#faturamento').innerText = "R$ " + data.faturamento;
            document.querySelector('#receita').innerText = "R$ " + data.receita;
            document.querySelector('#clientes').innerText = data.clientes;
            document.querySelector('#conversao').innerText = data.conversao + "%";
        })
        .catch(error => {
            console.error('Erro ao carregar dados:', error);
        });
}

export function inicializarEstatisticasDashboard() {
    filtroDashboard.onChange((periodo) => {
        carregarEstatisticas(periodo);
    });
    carregarEstatisticas(filtroDashboard.getPeriodo());
} 
