// Estoque JavaScript - Versão Atualizada com Caminhos Corretos

let isLoading = false;
let retryCount = 0;
const maxRetries = 3;

// URLs corretas para os endpoints
const API_BASE_URL = 'https://mygestorexample.codesky.com.br';
const ESTOQUE_ENDPOINTS = {
    getData: '/back/estoque/get_estoque_data.php',
    deleteVeiculo: '/back/estoque/delete_veiculo.php',
    saveVeiculo: '/back/estoque/save_veiculo.php',
    getDetalhes: '/back/estoque/get_veiculo_detalhes.php'
};

document.addEventListener('DOMContentLoaded', function() {
    // Aguardar um pouco antes de carregar para evitar conflitos
    setTimeout(() => {
        if (!isLoading) {
            carregarDadosEstoque();
            inicializarGraficos();
        }
    }, 500);
});

// Função para carregar dados do estoque
function carregarDadosEstoque() {
    if (isLoading) {
        return;
    }
    
    isLoading = true;
    
    // Usar o endpoint correto
    fetch(API_BASE_URL + ESTOQUE_ENDPOINTS.getData)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            isLoading = false;
            retryCount = 0;
            
            if (data.success) {
                atualizarEstatisticas(data);
                carregarTabelaEstoque(data.veiculos);
                atualizarGraficos(data);
            } else {
                mostrarMensagem('Erro ao carregar dados: ' + data.message, 'error');
            }
        })
        .catch(error => {
            isLoading = false;
            
            if (retryCount < maxRetries) {
                retryCount++;
                setTimeout(carregarDadosEstoque, 2000);
            } else {
                mostrarMensagem('Erro ao carregar dados após ' + maxRetries + ' tentativas', 'error');
                retryCount = 0;
            }
        });
}

// Atualizar estatísticas
function atualizarEstatisticas(data) {
    const totalEl = document.getElementById('totalVeiculos');
    const disponiveisEl = document.getElementById('disponiveis');
    const vendidosEl = document.getElementById('vendidos');
    const valorTotalEl = document.getElementById('valorTotal');

    if (totalEl) totalEl.textContent = data.total || 0;
    if (disponiveisEl) disponiveisEl.textContent = data.disponiveis || 0;
    if (vendidosEl) vendidosEl.textContent = data.vendidos || 0;
    if (valorTotalEl) valorTotalEl.textContent = formatarMoeda(data.valorTotal || 0);
}

// Carregar tabela de estoque
function carregarTabelaEstoque(veiculos) {
    const tbody = document.getElementById('estoqueTable');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (!veiculos || veiculos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted">Nenhum veículo encontrado</td></tr>';
        return;
    }

    veiculos.forEach(veiculo => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <div class="d-flex align-items-center">
                    <img src="${API_BASE_URL}/back/uploads/${veiculo.foto || 'default-vehicle.jpg'}" 
                         alt="${veiculo.marca} ${veiculo.modelo}" 
                         class="rounded me-2" 
                         style="width: 40px; height: 40px; object-fit: cover;"
                         onerror="this.src='${API_BASE_URL}/back/uploads/default-vehicle.jpg'">
                    <div>
                        <div class="fw-semibold">${veiculo.marca} ${veiculo.modelo}</div>
                        <small class="text-muted">${veiculo.placa || 'Sem placa'}</small>
                    </div>
                </div>
            </td>
            <td>${veiculo.marca} ${veiculo.modelo}</td>
            <td>${veiculo.ano}</td>
            <td>${formatarKM(veiculo.km)}</td>
            <td>${formatarMoeda(veiculo.valor_compra)}</td>
            <td>${formatarMoeda(veiculo.valor_venda)}</td>
            <td>
                <span class="status-badge ${veiculo.status === 'NAO VENDIDO' ? 'status-disponivel' : 'status-vendido'}">
                    ${veiculo.status === 'NAO VENDIDO' ? 'Disponível' : 'Vendido'}
                </span>
            </td>
            <td>${calcularTempoEstoque(veiculo.data_cadastro)}</td>
            <td>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-action btn-primary me-1" 
                            onclick="verDetalhesVeiculo(${veiculo.id})" 
                            title="Ver detalhes">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" class="btn btn-action btn-warning me-1" 
                            onclick="editarVeiculo(${veiculo.id})" 
                            title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-action btn-danger" 
                            onclick="excluirVeiculo(${veiculo.id})" 
                            title="Excluir">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Inicializar gráficos
function inicializarGraficos() {
    // Verificar se Chart.js está disponível
    if (typeof Chart === 'undefined') {
        console.error('Chart.js não está carregado');
        return;
    }

    // Gráfico de distribuição por tipo
    const ctxTipo = document.getElementById('tipoVeiculosChart');
    if (ctxTipo) {
        const context = ctxTipo.getContext('2d');
        window.tipoVeiculosChart = new Chart(context, {
            type: 'doughnut',
            data: {
                labels: ['Carros', 'Motos'],
                datasets: [{
                    data: [0, 0],
                    backgroundColor: ['#3b82f6', '#10b981'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Gráfico de valor por marca
    const ctxMarca = document.getElementById('valorMarcaChart');
    if (ctxMarca) {
        const context = ctxMarca.getContext('2d');
        window.valorMarcaChart = new Chart(context, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Valor Total',
                    data: [],
                    backgroundColor: '#3b82f6',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'R$ ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
}

// Atualizar gráficos
function atualizarGraficos(data) {
    if (window.tipoVeiculosChart && data.distribuicaoTipo) {
        window.tipoVeiculosChart.data.datasets[0].data = [
            data.distribuicaoTipo.carros || 0,
            data.distribuicaoTipo.motos || 0
        ];
        window.tipoVeiculosChart.update();
    }

    if (window.valorMarcaChart && data.valorPorMarca) {
        window.valorMarcaChart.data.labels = data.valorPorMarca.labels || [];
        window.valorMarcaChart.data.datasets[0].data = data.valorPorMarca.data || [];
        window.valorMarcaChart.update();
    }
}

// Funções auxiliares
function formatarMoeda(valor) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(valor);
}

function formatarKM(km) {
    return new Intl.NumberFormat('pt-BR').format(km) + ' km';
}

function calcularTempoEstoque(dataCadastro) {
    const data = new Date(dataCadastro);
    const hoje = new Date();
    const diffTime = Math.abs(hoje - data);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays + ' dias';
}

function mostrarMensagem(mensagem, tipo) {
    // Implementar exibição de mensagem se necessário
}

// Funções para ações dos veículos
function verDetalhesVeiculo(id) {
    fetch(API_BASE_URL + ESTOQUE_ENDPOINTS.getDetalhes + '?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Detalhes do veículo: ' + JSON.stringify(data.veiculo, null, 2));
            } else {
                alert('Erro ao buscar detalhes: ' + data.message);
            }
        })
        .catch(error => {
            alert('Erro ao buscar detalhes do veículo');
        });
}

function editarVeiculo(id) {
    alert('Funcionalidade de edição em desenvolvimento');
}

function excluirVeiculo(id) {
    if (confirm('Tem certeza que deseja excluir este veículo?')) {
        fetch(API_BASE_URL + ESTOQUE_ENDPOINTS.deleteVeiculo, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Veículo excluído com sucesso!');
                carregarDadosEstoque(); // Recarregar dados
            } else {
                alert('Erro ao excluir: ' + data.message);
            }
        })
        .catch(error => {
            alert('Erro ao excluir veículo');
        });
    }
}
