<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard - Estatísticas Empresariais</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estatisticas.css">
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <div class="overlay" id="overlay">
    
    <!-- Header -->
    <header class="main-header d-flex align-items-center">
        <button id="sidebarToggle" class="btn btn-sm me-3 d-none d-md-block">
            <i class="fas fa-bars"></i>
        </button>
        <button id="mobileToggle" class="btn btn-sm me-3 d-block d-md-none">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="d-flex align-items-center">
            <i class="fas fa-chart-line me-2 fs-5"></i>
            <h5 class="mb-0">Estatisticas</h5>
        </div>
        
        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown me-3">
                <button class="btn btn-sm  dropdown-toggle" type="button" id="periodDropdown" data-bs-toggle="dropdown">
                    <i class="fas fa-calendar-alt me-1"></i> Últimos 30 dias
                </button>
              <ul class="dropdown-menu dropdown-menu-end" id="periodOptions">
    <li><a class="dropdown-item" href="#" data-period="hoje"><i class="fas fa-calendar-day me-2"></i>Hoje</a></li>
    <li><a class="dropdown-item" href="#" data-period="7dias"><i class="fas fa-calendar-week me-2"></i>Últimos 7 dias</a></li>
    <li><a class="dropdown-item active" href="#" data-period="30dias"><i class="fas fa-calendar-alt me-2"></i>Últimos 30 dias</a></li>
    <li><a class="dropdown-item" href="#" data-period="ano"><i class="fas fa-calendar me-2"></i>Este ano</a></li>
</ul>

            </div>
            <button class="btn btn-sm btn-primary-custom btn-custom me-3">
                <i class="fas fa-download me-1"></i> Exportar Dados
            </button>
            <button class="btn btn-sm theme-switch" id="themeToggle">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </header>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-items mt-2">
            <div class="sidebar-item">
                <a href="principal"><i class="fas fa-home me-2"></i> <span>Visão Geral</span></a>
            </div>
            <div class="sidebar-item active">
                <a href="estatisticas"><i class="fas fa-chart-bar me-2"></i> <span>Estatísticas</span></a>
            </div>
            <div class="sidebar-item">
                <a href="colaboradores"><i class="fas fa-users me-2"></i> <span>Colaboradores</span></a>
            </div>
            <div class="sidebar-item">
                <a href="gestao-colaboradores"><i class="fas fa-user-cog me-2"></i> <span>Gestão de Colaboradores</span></a>
            </div>
            <div class="sidebar-item">
                <a href="estoque"><i class="fas fa-car me-2"></i> <span>Estoque</span></a>
            </div>
            <div class="sidebar-item">
                <a href="gestao-metas"><i class="fas fa-bullseye me-2"></i> <span>Gestão de Metas</span></a>
            </div>
            <div class="sidebar-item">
                <a href="configuracoes"><i class="fas fa-cog me-2"></i> <span>Configurações</span></a>
            </div>
            
            <hr class="mx-3">
            
            <div class="sidebar-item" id="logout-button">
                <i class="fas fa-sign-out-alt me-2"></i> <span>Sair</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="content" id="content">
        <!-- Page Header -->
        <div class="mb-4 fade-in">
            <h2 class="fw-bold mb-2" style="color: var(--primary-color);">Estatísticas</h2>
            <p class="text-muted mb-0">Análise completa de performance e indicadores-chave de negócio</p>
        </div>

        <!-- KPI Cards -->
        <section class="analytics-section fade-in">
            <div class="kpi-grid">
                <div class="stat-card kpi-receita">
                    <div class="card-body">
                        <div class="kpi-top-bar">
                            <div class="kpi-icon" style="background:linear-gradient(135deg,#3b82f6 60%,#06b6d4 100%);color:#fff;"><i class="fas fa-coins"></i></div>
                            <div>
                                <div class="metric-label mb-1">Receita Total</div>
                                <div class="metric-value">R$ </div>
                            </div>
                        </div>
                        <div class="metric-trend trend-up"><i class="fas fa-arrow-up me-1"></i>+%</div>
                        <div class="progress progress-custom">
                            <div class="progress-bar progress-bar-custom bg-success" style="width: 85%"></div>
                        </div>
                        <div class="kpi-meta">Meta: R$ </div>
                    </div>
                </div>
                <div class="stat-card kpi-vendas">
                    <div class="card-body">
                        <div class="kpi-top-bar">
                            <div class="kpi-icon" style="background:linear-gradient(135deg,#10b981 60%,#3b82f6 100%);color:#fff;"><i class="fas fa-shopping-cart"></i></div>
                            <div>
                                <div class="metric-label mb-1">Vendas Finalizadas</div>
                                <div class="metric-value"></div>
                            </div>
                        </div>
                        <div class="metric-trend trend-up"><i class="fas fa-arrow-up me-1"></i>+12.5%</div>
                        <div class="progress progress-custom">
                            <div class="progress-bar progress-bar-custom bg-primary" style="width: 78%"></div>
                        </div>
                        <div class="kpi-meta">Meta mensal: </div>
                    </div>
                </div>
                <div class="stat-card kpi-leads">
                    <div class="card-body">
                        <div class="kpi-top-bar">
                            <div class="kpi-icon" style="background:linear-gradient(135deg,#06b6d4 60%,#8b5cf6 100%);color:#fff;"><i class="fas fa-user-check"></i></div>
                            <div>
                                <div class="metric-label mb-1">Leads Qualificados</div>
                                <div class="metric-value"></div>
                            </div>
                        </div>
                        <div class="metric-trend trend-up"><i class="fas fa-arrow-up me-1"></i>+8.7%</div>
                        <div class="progress progress-custom">
                            <div class="progress-bar progress-bar-custom bg-info" style="width: 92%"></div>
                        </div>
                        <div class="kpi-meta">Conversão: %</div>
                    </div>
                </div>
            </div>
            <div class="kpi-grid">
                <div class="stat-card kpi-ticket">
                    <div class="card-body">
                        <div class="kpi-top-bar">
                            <div class="kpi-icon" style="background:linear-gradient(135deg,#f59e0b 60%,#fbbf24 100%);color:#fff;"><i class="fas fa-ticket-alt"></i></div>
                            <div>
                                <div class="metric-label mb-1">Ticket Médio</div>
                                <div class="metric-value">R$ </div>
                            </div>
                        </div>
                        <div class="metric-trend trend-up"><i class="fas fa-arrow-up me-1"></i>+%</div>
                        <div class="progress progress-custom">
                            <div class="progress-bar progress-bar-custom bg-warning" style="width: 88%"></div>
                        </div>
                        <div class="kpi-meta">Ano anterior: R$ </div>
                    </div>
                </div>
                <div class="stat-card kpi-tempo">
                    <div class="card-body">
                        <div class="kpi-top-bar">
                            <div class="kpi-icon" style="background:linear-gradient(135deg,#06b6d4 60%,#3b82f6 100%);color:#fff;"><i class="fas fa-clock"></i></div>
                            <div>
                                <div class="metric-label mb-1">Tempo Médio Venda</div>
                                <div class="metric-value"> <small class="fs-6">dias</small></div>
                            </div>
                        </div>
                        <div class="metric-trend trend-down"><i class="fas fa-arrow-down me-1"></i>-2.1 dias</div>
                        <div class="progress progress-custom">
                            <div class="progress-bar progress-bar-custom bg-success" style="width: 75%"></div>
                        </div>
                        <div class="kpi-meta">Meta: ≤  dias</div>
                    </div>
                </div>
                <div class="stat-card kpi-margem">
                    <div class="card-body">
                        <div class="kpi-top-bar">
                            <div class="kpi-icon" style="background:linear-gradient(135deg,#10b981 60%,#f59e0b 100%);color:#fff;"><i class="fas fa-percentage"></i></div>
                            <div>
                                <div class="metric-label mb-1">Margem Bruta</div>
                                <div class="metric-value"><small class="fs-6">%</small></div>
                            </div>
                        </div>
                        <div class="metric-trend trend-up"><i class="fas fa-arrow-up me-1"></i>+1.7%</div>
                        <div class="progress progress-custom">
                            <div class="progress-bar progress-bar-custom bg-success" style="width: 83%"></div>
                        </div>
                        <div class="kpi-meta">Setor: 1%</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Charts Section -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Análise de Performance</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h5 class="chart-title">Tendência de Vendas e Receita</h5>
                            
                        </div>
                        <canvas id="salesTrendChart" height="300"></canvas>
                    </div>
                </div>

               <div class="col-lg-4">
    <div class="chart-container h-100">
        <div class="chart-header">
            <h5 class="chart-title">Top Vendedores</h5>
        </div>
        <div class="performance-list">
            <!-- Os itens serão carregados dinamicamente aqui -->
            <div class="text-muted p-3">Carregando dados...</div>
        </div>
    </div>
</div>
            </div>
        </section>

        <!-- Market Analysis -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Análise de Mercado</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h5 class="chart-title">Distribuição por Segmento</h5>
                        </div>
                        <canvas id="segmentChart" ></canvas>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h5 class="chart-title">Marcas Mais Vendidas</h5>
                        </div>
                        <canvas id="brandChart" ></canvas>
                    </div>
                </div>
            </div>
        </section>

        <!-- Estoque por Categoria -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Análise de Estoque</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-12">
                    <div class="data-table">
                        <div class="chart-header">
                            <h5 class="chart-title">Estoque por Categoria</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0" id="tabelaEstoque">
                                <thead>
                                    <tr>
                                        <th>Categoria</th>
                                        <th>Quantidade</th>
                                        <th>Valor Total</th>
                                        <th>Percentual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Conteúdo injetado pelo JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Analysis -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Análise de Clientes</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-12">
                    <div class="data-table">
                        <div class="chart-header">
                            <h5 class="chart-title">Principais Clientes</h5>
                            <button class="btn btn-sm btn-outline-primary" id="btn-clientes-toggle">
                                <i class="fas fa-external-link-alt me-1"></i>Ver todos
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0" id="tabelaClientes">
                             <thead>
    <tr>
        <th>Cliente</th>
        <th>Total de Compras</th>
        <th>Valor Total</th>
        <th>Última Compra</th>
        <th>Ações</th>
    </tr>
</thead>
<tbody>
    <!-- Conteúdo injetado pelo JS -->
</tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Comparativo Geral -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Comparativo Geral</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-12">
                    <div class="data-table">
                        <div class="chart-header">
                            <h5 class="chart-title">Resumo Geral</h5>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm" id="filtroColaborador" style="width: auto;">
                                    <option value="">Todos os Colaboradores</option>
                                </select>
                                <button class="btn btn-sm btn-outline-primary" id="btnAtualizarComparativo">
                                    <i class="fas fa-sync-alt me-1"></i>Atualizar
                                </button>
                            </div>
                        </div>
                        
                        <!-- Cards de Resumo -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stat-content">
                                        <h3 class="stat-value" id="totalColaboradoresComparativo">--</h3>
                                        <p class="stat-label">Total de Colaboradores</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="stat-content">
                                        <h3 class="stat-value" id="totalVendasComparativo">--</h3>
                                        <p class="stat-label">Total de Vendas</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                        <i class="fas fa-coins"></i>
                                    </div>
                                    <div class="stat-content">
                                        <h3 class="stat-value" id="receitaTotalComparativo">--</h3>
                                        <p class="stat-label">Receita Total</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                                        <i class="fas fa-ticket-alt"></i>
                                    </div>
                                    <div class="stat-content">
                                        <h3 class="stat-value" id="ticketMedioComparativo">--</h3>
                                        <p class="stat-label">Ticket Médio</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tabela de Vendas por Colaborador -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Colaborador</th>
                                        <th>Total de Vendas</th>
                                        <th>Receita Total</th>
                                        <th>Ticket Médio</th>
                                        <th>Performance</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelaVendasColaborador">
                                    <!-- Dados carregados dinamicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
<div class="modal fade" id="modalDetalhesCliente" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detalhes do Cliente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div id="detalhesConteudo">
          <p>Carregando...</p>
        </div>
      </div>
    </div>
  </div>
</div>

    <!-- Scripts -->
    <script src="../../js/auth.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/scriptdefalt.js"></script>
    <script src="js/estatisticas/estatisticas.js"></script>
    
    <!-- Logout Script -->
    <script>
        document.getElementById('logout-button').addEventListener('click', function() {
            Swal.fire({
                title: 'Sair do sistema?',
                text: 'Você tem certeza que deseja sair?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sim, sair',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    // 1. Faz uma requisição para o servidor encerrar a sessão (se necessário)
                    fetch('../../back/logout.php', {
                        method: 'POST',
                        credentials: 'same-origin' // Envia cookies se estiver no mesmo domínio
                    }).then(() => {
                        // 2. Limpa dados do lado do cliente (localStorage, sessionStorage, cookies)
                        localStorage.clear();    // Remove tudo do localStorage
                        sessionStorage.clear();  // Remove tudo do sessionStorage
                        
                        // 3. Limpa cookies (opcional, se necessário)
                        document.cookie.split(";").forEach(cookie => {
                            const [name] = cookie.split("=");
                            document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                        });

                        // 4. Mostra mensagem de sucesso e redireciona
                        Swal.fire({
                            icon: 'success',
                            title: 'Logout realizado!',
                            text: 'Você será redirecionado...',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '../../index.php';
                        });
                    }).catch(error => {
                        console.error("Erro ao fazer logout:", error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Erro ao sair',
                            text: 'Ocorreu um problema ao encerrar a sessão.'
                        });
                    });
                }
            });
        });
    </script>
</body>
</html>
