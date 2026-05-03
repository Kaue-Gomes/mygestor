// vendasManager.js

class VendasManagerPro {
    constructor() {
        this.vendasRecentes = [];
        this.config = {
            refreshInterval: 30000, // 30 segundos
            maxRetries: 3,
            retryDelay: 1000
        };
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializeTooltips();
        this.setupRefreshInterval();
    }

    setupEventListeners() {
        // Event listeners serão configurados aqui
    }

    async carregarVendasRecentes() {
        try {
            this.toggleLoading(true);
            const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/vendas_recentes.php');
            const json = await response.json();

            if (json.status === 'success') {
                const tbody = document.querySelector('#tabelaVendas tbody');
                if (tbody) {
                    tbody.innerHTML = '';

                    json.dados.forEach((venda, i) => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle p-2 me-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; ">
                                        <span>${venda.cliente_nome.split(' ').map(n => n[0]).join('').substring(0, 2)}</span>
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-medium">${venda.cliente_nome}</p>
                                        <small class="text-muted">${venda.cliente_email}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                ${venda.marca} ${venda.modelo}<br>
                                <small>${venda.combustivel}</small>
                            </td>
                            <td>R$ ${parseFloat(venda.valor_venda).toFixed(2)}</td>
                            
                        `;
                        tbody.appendChild(tr);
                    });

                    this.vendasRecentes = json.dados;
                    this.updateDashboardStats();
                    this.preloadImages();
                }
            }
        } catch (e) {
            console.error('Erro ao buscar vendas recentes:', e);
            this.showError('Erro ao carregar vendas recentes');
        } finally {
            this.toggleLoading(false);
        }
    }

    renderizarTabelaVendas(filtro = '') {
        const tbody = document.querySelector('#tabelaVendas tbody');
        if (!tbody) return;

        tbody.innerHTML = '';

        const vendasFiltradas = this.vendasRecentes.filter(venda =>
            venda.cliente_nome.toLowerCase().includes(filtro.toLowerCase())
        );

        vendasFiltradas.forEach((venda, i) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="ps-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle p-2 me-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <span>${venda.cliente_nome.split(' ').map(n => n[0]).join('').substring(0, 2)}</span>
                        </div>
                        <div>
                            <p class="mb-0 fw-medium">${venda.cliente_nome}</p>
                            <small class="text-muted">${venda.cliente_email}</small>
                        </div>
                    </div>
                </td>
                <td>
                    ${venda.marca} ${venda.modelo}<br>
                    <small>${venda.combustivel}</small>
                </td>
                <td>R$ ${parseFloat(venda.valor_venda).toFixed(2)}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="vendasManagerPro.mostrarDetalhesVenda(${i})">
                        Detalhes
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    mostrarDetalhesVenda(index) {
        // ... (mesmo código do arquivo original)
        // Copiar o método completo daqui
    }

    gerarInfoEndereco(venda) {
        // ... (mesmo código do arquivo original)
    }

    gerarInfoPagamento(venda) {
        // ... (mesmo código do arquivo original)
    }

    updateDashboardStats() {
        // ... (mesmo código do arquivo original)
    }

    calculateStats() {
        // ... (mesmo código do arquivo original)
    }

    getIniciais(nome) {
        // ... (mesmo código do arquivo original)
    }

    formatarMoeda(valor) {
        // ... (mesmo código do arquivo original)
    }

    formatarData(data) {
        // ... (mesmo código do arquivo original)
    }

    formatarDataCompleta(data) {
        // ... (mesmo código do arquivo original)
    }

    formatarKm(km) {
        // ... (mesmo código do arquivo original)
    }

    toggleLoading(show) {
        // ... (mesmo código do arquivo original)
    }

    showModal(content) {
        // ... (mesmo código do arquivo original)
    }

    showError(message) {
        // ... (mesmo código do arquivo original)
    }

    showSuccessMessage(message) {
        // ... (mesmo código do arquivo original)
    }

    clearErrors() {
        // ... (mesmo código do arquivo original)
    }

    initializeTooltips() {
        // ... (mesmo código do arquivo original)
    }

    setupRefreshInterval() {
        setInterval(() => {
            this.carregarVendasRecentes();
        }, this.config.refreshInterval);
    }

    preloadImages() {
        // ... (mesmo código do arquivo original)
    }

    filtrarVendas(filtro) {
        // ... (mesmo código do arquivo original)
    }

    renderizarVendasFiltradas(vendas) {
        // ... (mesmo código do arquivo original)
    }

    criarLinhaVenda(venda, index) {
        // ... (mesmo código do arquivo original)
    }

    debounce(func, wait) {
        // ... (mesmo código do arquivo original)
    }

    throttle(func, limit) {
        // ... (mesmo código do arquivo original)
    }
}

// Extensões da classe VendasManagerPro
VendasManagerPro.prototype.filtrarPorPeriodo = function(periodo) {
    // ... (mesmo código do arquivo original)
};

VendasManagerPro.prototype.exportarDados = function() {
    // ... (mesmo código do arquivo original)
};

VendasManagerPro.prototype.convertToCSV = function(data) {
    // ... (mesmo código do arquivo original)
};

VendasManagerPro.prototype.downloadCSV = function(csv, filename) {
    // ... (mesmo código do arquivo original)
};

VendasManagerPro.prototype.imprimirRelatorio = function() {
    // ... (mesmo código do arquivo original)
};

VendasManagerPro.prototype.gerarRelatorioImpressao = function() {
    // ... (mesmo código do arquivo original)
};

VendasManagerPro.prototype.toggleAutoRefresh = function(enabled) {
    // ... (mesmo código do arquivo original)
};

VendasManagerPro.prototype.showNotification = function(message, type = 'info') {
    // ... (mesmo código do arquivo original)
};

export default VendasManagerPro; 
