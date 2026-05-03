<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor - Relatórios Vendas e Financeiro</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/relatorios.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../../assets/img/android-chrome-192x192.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Header -->
            <header class="main-header">
                <button id="sidebarToggle" class="btn btn-sm me-3 d-none d-md-block">
                    <i class="fas fa-bars"></i>
                </button>
                <button id="mobileToggle" class="btn btn-sm me-3 d-block d-md-none">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-line me-2"></i>
                    <h5 class="mb-0 d-none d-md-block">Relatórios Vendas & Financeiro</h5>
                </div>
                <div class="ms-auto d-flex align-items-center">
                    <button class="btn btn-sm theme-switch" id="themeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
            </header>

            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-items mt-2">
                    <div class="sidebar-item">
                        <a href="administracao"><i class="fas fa-tachometer-alt me-2"></i> <span>Dashboard</span></a>
                    </div>
                    <div class="sidebar-item">
                        <a href="funcionarios"><i class="fas fa-users me-2"></i> <span>Funcionários</span></a>
                    </div>
                    <div class="sidebar-item">
                        <a href="veiculos"><i class="fas fa-car me-2"></i> <span>Veículos</span></a>
                    </div>
                    <div class="sidebar-item">
                        <a href="uploads"><i class="fas fa-upload me-2"></i> <span>Uploads</span></a>
                    </div>
                    <div class="sidebar-item active">
                        <a href="relatorios"><i class="fas fa-chart-bar me-2"></i> <span>Relatórios</span></a>
                    </div>
                    <div class="sidebar-item">
                        <a href="mensagens"><i class="fas fa-envelope me-2"></i> <span>Mensagens</span></a>
                    </div>
                    <div class="sidebar-item">
            <a href="config"><i class="fas fa-gear me-2"></i> <span>Configurações</span></a>
        </div>
                    <hr>
                    <div class="sidebar-item" id="logout-button">
                        <i class="fas fa-sign-out-alt"></i> <span>Sair</span>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="content" id="content">
                <!-- Filtros -->
                <div class="filter-section">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Período</label>
                            <select class="form-select" id="periodFilter">
                                <option value="7">Últimos 7 dias</option>
                                <option value="30" selected>Últimos 30 dias</option>
                                <option value="90">Últimos 90 dias</option>
                                <option value="365">Último ano</option>
                                <option value="custom">Período personalizado</option>
                            </select>
                        </div>
                        
                        <!-- Filtro de período personalizado (inicialmente oculto) -->
                        <div class="col-md-6" id="customPeriodFilter" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Data Inicial</label>
                                    <input type="date" class="form-control" id="dataInicial">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Data Final</label>
                                    <input type="date" class="form-control" id="dataFinal">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Vendedor</label>
                            <select class="form-select" id="vendedorFilter">
                                <option value="all">Todos os vendedores</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Categoria</label>
                            <select class="form-select" id="categoriaFilter">
                                <option value="all">Todas as categorias</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary w-100" id="aplicarFiltros">
                                <i class="fas fa-filter me-2"></i>Aplicar Filtros
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cards de Estatísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Total de Vendas</h6>
                                    <h3 class="mb-0"></h3>
                                    <small class="opacity-75">+12% vs mês anterior</small>
                                </div>
                                <i class="fas fa-car fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card success">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Receita Total</h6>
                                    <h3 class="mb-0">R$ </h3>
                                    <small class="opacity-75">+18% vs mês anterior</small>
                                </div>
                                <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card warning">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Lucro Bruto</h6>
                                    <h3 class="mb-0">R$ </h3>
                                    <small class="opacity-75">+8% vs mês anterior</small>
                                </div>
                                <i class="fas fa-chart-line fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Ticket Médio</h6>
                                    <h3 class="mb-0">R$ </h3>
                                    <small class="opacity-75">+5% vs mês anterior</small>
                                </div>
                                <i class="fas fa-receipt fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráficos -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="chart-container">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Evolução de Vendas e Receita</h5>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="chartType" id="vendas" autocomplete="off" checked>
                                    <label class="btn btn-outline-primary btn-sm" for="vendas">Vendas</label>
                                    <input type="radio" class="btn-check" name="chartType" id="receita" autocomplete="off">
                                    <label class="btn btn-outline-primary btn-sm" for="receita">Receita</label>
                                </div>
                            </div>
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="chart-container">
                            <h5 class="mb-3">Vendas por Categoria</h5>
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Seção Financeira -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3">
                            <i class="fas fa-chart-pie me-2"></i>Análise Financeira
                        </h4>
                    </div>
                </div>

                <!-- Métricas Financeiras -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="financial-card">
                            <div class="d-flex align-items-center">
                                <div class="metric-icon revenue me-3">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 text-muted">Receita Bruta</h6>
                                    <h4 class="mb-0">R$ </h4>
                                    <small class="text-success"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="financial-card">
                            <div class="d-flex align-items-center">
                                <div class="metric-icon profit me-3">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 text-muted">Lucro Líquido</h6>
                                    <h4 class="mb-0">R$ </h4>
                                    <small class="text-success"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="financial-card">
                            <div class="d-flex align-items-center">
                                <div class="metric-icon cost me-3">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 text-muted">Custos Totais</h6>
                                    <h4 class="mb-0">R$ </h4>
                                    <small class="text-danger"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="financial-card">
                            <div class="d-flex align-items-center">
                                <div class="metric-icon margin me-3">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 text-muted">Margem de Lucro</h6>
                                    <h4 class="mb-0">%</h4>
                                    <small class="text-warning">-</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Análise de Fluxo de Caixa -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h5 class="mb-3">Fluxo de Caixa</h5>
                            <canvas id="cashFlowChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h5 class="mb-3">Análise de Custos</h5>
                            <canvas id="costAnalysisChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Tabela de Vendas Detalhadas -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm border-0 rounded-lg">
                            <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-table me-2"></i>Vendas Detalhadas
                                </h6>
                                
                                <div class="dropdown">
  <button class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
    <i class="fas fa-download me-2"></i>Exportar
  </button>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" onclick="exportarRelatorio('pdf')">PDF</a></li>
    <li><a class="dropdown-item" onclick="exportarRelatorio('xls')">Excel</a></li>
    <li><a class="dropdown-item" onclick="exportarRelatorio('csv')">CSV</a></li>
    <li><a class="dropdown-item" onclick="exportarRelatorio('json')">JSON</a></li>
  </ul>
</div>

                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Data</th>
                                                <th>Veículo</th>
                                                <th>Cliente</th>
                                                <th>Vendedor</th>
                                                <th>Valor Venda</th>
                                                <th>Valor Compra</th>
                                                <th>Lucro</th>
                                                <th>Margem</th>
                                                <th>Status</th>
                                                <th>Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody id="salesTableBody">
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

             
</div>

            </div>
        </div>
    </div>
<div class="modal fade" id="modalDetalhesVenda" tabindex="-1" aria-labelledby="modalDetalhesVendaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetalhesVendaLabel">Detalhes da Venda</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body" id="modalDetalhesConteudo">
        <p>Carregando...</p>
      </div>
    </div>
  </div>
</div>

    <!-- Scripts de dependência -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="js/scriptadmin.js"></script>

    <!-- Scripts dos gráficos -->
    <script  src="js/relatorios/relatorios.js"></script>
    </body>
</html>
