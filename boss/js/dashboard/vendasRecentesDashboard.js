// vendasRecentesDashboard.js

import filtroDashboard from './filtroDashboard.js';

function carregarVendasRecentesComFiltro() {
    if (window.vendasManagerPro && typeof window.vendasManagerPro.carregarVendasRecentes === 'function') {
        window.vendasManagerPro.carregarVendasRecentes();
    }
}

export function inicializarVendasRecentesDashboard() {
    filtroDashboard.onChange(() => {
        carregarVendasRecentesComFiltro();
    });
    // Carregamento inicial
    carregarVendasRecentesComFiltro();
} 
