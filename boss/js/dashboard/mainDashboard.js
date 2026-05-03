// mainDashboard.js

import VendasManagerPro from './vendasManager.js';
import TarefasManager from './tarefasManager.js';
import CalendarioManager from './calendarioManager.js';
import inicializarFAB from './fab.js';
import { debounce } from './utils.js';
import filtroDashboard from './filtroDashboard.js';
import { inicializarGraficosDashboard } from './graficosDashboard.js';
import { inicializarEstatisticasDashboard } from './estatisticasDashboard.js';
import { inicializarVendasRecentesDashboard } from './vendasRecentesDashboard.js';

// Instâncias globais
window.vendasManagerPro = new VendasManagerPro();
window.tarefasManager = new TarefasManager();
window.calendarioManager = new CalendarioManager();

// Inicializa FAB
inicializarFAB();

// Inicializa gráficos e estatísticas
inicializarGraficosDashboard();
inicializarEstatisticasDashboard();

// Inicializa vendas recentes sincronizadas com o filtro
inicializarVendasRecentesDashboard();

// Filtro de período (dropdown)
document.querySelectorAll('.dropdown-menu[aria-labelledby="periodDropdown"] .dropdown-item').forEach(item => {
    item.addEventListener('click', function (e) {
        e.preventDefault();
        const texto = this.innerText.trim();
        let periodo = '7dias';
        if (texto.includes('Hoje')) periodo = 'hoje';
        else if (texto.includes('7 dias')) periodo = '7dias';
        else if (texto.includes('mês')) periodo = 'mes';
        else if (texto.includes('ano')) periodo = 'ano';
        document.querySelector('#periodDropdown').innerHTML = `<i class="fas fa-calendar-alt me-1"></i> ${texto}`;
        filtroDashboard.setPeriodo(periodo);
    });
});

// Agrupamento
const agrupamentoBtns = document.getElementById('agrupamentoBtns');
if (agrupamentoBtns) {
    const agrupamentoButtons = agrupamentoBtns.querySelectorAll('button');
    agrupamentoButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const tipo = this.getAttribute('data-group');
            agrupamentoButtons.forEach(b => b.classList.remove('btn-primary'));
            this.classList.add('btn-primary');
            filtroDashboard.setAgrupamento(tipo);
        });
    });
}

// Busca em tempo real para vendas
window.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchVendas');
    if (searchInput) {
        const debouncedSearch = debounce((value) => {
            window.vendasManagerPro.filtrarVendas(value);
        });
        searchInput.addEventListener('input', (e) => {
            debouncedSearch(e.target.value);
        });
    }
    // Exportação
    const btnExportar = document.getElementById('exportarVendas');
    if (btnExportar) {
        btnExportar.addEventListener('click', () => {
            window.vendasManagerPro.exportarDados();
        });
    }
    // Impressão
    const btnImprimir = document.getElementById('imprimirVendas');
    if (btnImprimir) {
        btnImprimir.addEventListener('click', () => {
            window.vendasManagerPro.imprimirRelatorio();
        });
    }
    // Atualização automática
    const toggleAutoRefresh = document.getElementById('toggleAutoRefresh');
    if (toggleAutoRefresh) {
        toggleAutoRefresh.addEventListener('change', function() {
            window.vendasManagerPro.toggleAutoRefresh(this.checked);
        });
    }
}); 
