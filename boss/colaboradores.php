<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Colaboradores - Sistema Concessionária</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/colaboradores.css">
</head>
<body>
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
            <h5 class="mb-0">Analytics de Colaboradores</h5>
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
            <div class="sidebar-item">
                <a href="estatisticas"><i class="fas fa-chart-bar me-2"></i> <span>Estatísticas</span></a>
            </div>
            <div class="sidebar-item active">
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
            <h2 class="fw-bold mb-2" style="color: var(--primary-color);">Analytics de Colaboradores</h2>
            <p class="text-muted mb-0">Análise completa da performance da equipe de vendas e colaboradores</p>
        </div>

        <!-- Comparison Section -->
        <section class="analytics-section fade-in">
            <div class="comparison-card">
                <h3 class="mb-1">Comparativo Geral da Equipe</h3>
                <p class="mb-0 opacity-75" id="period-description">Performance consolidada dos últimos 30 dias</p>

                <div class="comparison-grid">
                    <div class="comparison-item">
                        <div class="comparison-value" id="colaboradores-count">--</div>
                        <div class="comparison-label">Total de Colaboradores</div>
                    </div>
                    <div class="comparison-item">
                       <div class="comparison-value" id="vendas-count">--</div>
                        <div class="comparison-label">Vendas Realizadas</div>
                    </div>
                    <div class="comparison-item">
                        <div class="comparison-value" id="receita-total">--</div>
                        <div class="comparison-label">Receita Gerada</div>
                    </div>
                    <div class="comparison-item">
                       <div class="comparison-value" id="media-vendas">--</div>
                        <div class="comparison-label">Vendas/por colaborador</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KPI Cards -->
        <section class="analytics-section fade-in">
            <div class="kpi-grid">
                 <div class="stat-card" id="kpi-top-performer">
                    <div class="kpi-top-bar">
                        <div class="kpi-icon" style="background:linear-gradient(135deg,#3b82f6 60%,#06b6d4 100%);color:#fff;">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div>
                            <div class="metric-label mb-1">Top Performer</div>
                            <div class="metric-value">Carlos Silva</div>
                        </div>
                    </div>
                    <div class="metric-trend trend-up"><i class="fas fa-arrow-up me-1"></i>23 vendas este mês</div>
                    <div class="progress progress-custom">
                        <div class="progress-bar progress-bar-custom bg-primary" style="width: 95%"></div>
                    </div>
                    <div class="kpi-meta">R$ 1.2M em vendas | 5 anos na empresa</div>
                </div>

             <div class="stat-card" id="kpi-senior">
                    <div class="kpi-top-bar">
                        <div class="kpi-icon" style="background:linear-gradient(135deg,#10b981 60%,#3b82f6 100%);color:#fff;">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <div>
                            <div class="metric-label mb-1">Colaborador Sênior</div>
                            <div class="metric-value">Maria Santos</div>
                        </div>
                    </div>
                    <div class="metric-trend trend-up"><i class="fas fa-calendar me-1"></i>12 anos na empresa</div>
                    <div class="progress progress-custom">
                        <div class="progress-bar progress-bar-custom bg-success" style="width: 88%"></div>
                    </div>
                    <div class="kpi-meta"></div>
                </div>

                 <div class="stat-card" id="kpi-ticket">
                    <div class="kpi-top-bar">
                        <div class="kpi-icon" style="background:linear-gradient(135deg,#f59e0b 60%,#fbbf24 100%);color:#fff;">
                            <i class="fas fa-star"></i>
                        </div>
                        <div>
                            <div class="metric-label mb-1">Maior Ticket Médio</div>
                            <div class="metric-value">R$ 78.5K</div>
                        </div>
                    </div>
                    <div class="metric-trend trend-up"><i class="fas fa-arrow-up me-1"></i>João Ferreira</div>
                    <div class="progress progress-custom">
                        <div class="progress-bar progress-bar-custom bg-warning" style="width: 92%"></div>
                    </div>
                    <div class="kpi-meta">Especialista em veículos premium</div>
                </div>
            </div>

            <div class="kpi-grid">
                <div class="stat-card" id="kpi-growth">
                    <div class="kpi-top-bar">
                        <div class="kpi-icon" style="background:linear-gradient(135deg,#06b6d4 60%,#8b5cf6 100%);color:#fff;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div>
                            <div class="metric-label mb-1">Maior Crescimento</div>
                            <div class="metric-value">+185%</div>
                        </div>
                    </div>
                    <div class="metric-trend trend-up"><i class="fas fa-arrow-up me-1"></i>Ana Costa</div>
                    <div class="progress progress-custom">
                        <div class="progress-bar progress-bar-custom bg-info" style="width: 100%"></div>
                    </div>
                    <div class="kpi-meta">De 4 para 11 vendas/mês</div>
                </div>

               <div class="stat-card" id="kpi-new-hires">
                    <div class="kpi-top-bar">
                        <div class="kpi-icon" style="background:linear-gradient(135deg,#8b5cf6 60%,#ec4899 100%);color:#fff;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <div class="metric-label mb-1">Novos Colaboradores</div>
                            <div class="metric-value">8</div>
                        </div>
                    </div>
                    <div class="metric-trend trend-up"><i class="fas fa-calendar me-1"></i>Últimos 3 meses</div>
                    <div class="progress progress-custom">
                        <div class="progress-bar progress-bar-custom" style="width: 72%; background: linear-gradient(135deg,#8b5cf6,#ec4899);"></div>
                    </div>
                    <div class="kpi-meta">4 vendedores, 2 técnicos, 2 admin</div>
                </div>

                <div class="stat-card" id="kpi-sale-time">
                    <div class="kpi-top-bar">
                        <div class="kpi-icon" style="background:linear-gradient(135deg,#ef4444 60%,#f97316 100%);color:#fff;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="metric-label mb-1">Tempo Médio de Venda</div>
                            <div class="metric-value">8.5 <small class="fs-6">dias</small></div>
                        </div>
                    </div>
                    <div class="metric-trend trend-down"><i class="fas fa-arrow-down me-1"></i>-1.2 dias vs mês anterior</div>
                    <div class="progress progress-custom">
                        <div class="progress-bar progress-bar-custom bg-success" style="width: 78%"></div>
                    </div>
                    <div class="kpi-meta">Meta: ≤ 10 dias | Melhor: 4.2 dias</div>
                </div>
            </div>
        </section>

        <!-- Charts Section -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Performance Individual</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                   <div class="chart-container" style="height: 400px;">
                        <div class="chart-header">
                            <h5 class="chart-title">Ranking de Vendas por Colaborador</h5>
                        </div>
                        <canvas id="teamPerformanceChart" height="300"></canvas>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="chart-container h-100">
                        <div class="chart-header">
                            <h5 class="chart-title">Top 10 Vendedores</h5>
                        </div>
                        <div class="performance-list" id="topSellers">
                            <!-- Conteúdo será carregado dinamicamente -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Time Analysis -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Análise Temporal</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h5 class="chart-title">Evolução da Equipe</h5>
                        </div>
                        <canvas id="teamEvolutionChart"></canvas>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="chart-container " style="height: 400px;">
                        <div class="chart-header">
                            <h5 class="chart-title">Tempo de Casa vs Performance</h5>
                        </div>
                        <canvas id="tenurePerformanceChart"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <!-- Detailed Table -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Detalhamento de Colaboradores</h3>
            
         <div class="row g-4 mb-4">
    <div class="col-lg-12">
        <div class="data-table">
            <div class="chart-header d-flex justify-content-between align-items-center">
                <h5 class="chart-title mb-0">Todos os Colaboradores</h5>
                <div>
                    <button class="btn btn-sm btn-outline-primary me-2">
                        <i class="fas fa-filter me-1"></i>Filtros
                    </button>
                    <button class="btn btn-sm btn-primary-custom">
                        <i class="fas fa-user-plus me-1"></i>Novo Colaborador
                    </button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Colaborador</th>
                            <th>Cargo</th>
                            <th>Tempo de Casa</th>
                            <th>Vendas</th>
                            <th>Receita Gerada</th>
                            <th>Ticket Médio</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="collaboratorsTable">
                        <!-- Conteúdo será carregado dinamicamente -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
        </section>
    </main>

    <!-- Modal Detalhes do Colaborador -->
    <div class="modal fade" id="modalDetalhesColaborador" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalhes do Colaborador</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body" id="modalColaboradorContent">
                    <!-- Conteúdo será carregado dinamicamente -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary" id="btnEditarColaborador">Editar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Adicionar/Editar Colaborador -->
    <div class="modal fade" id="modalColaborador" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalColaboradorTitle">Adicionar Novo Colaborador</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <form id="formColaborador">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="text" class="form-control" id="telefone" name="telefone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="departamento" class="form-label">Departamento</label>
                                <select class="form-select" id="departamento" name="departamento" required>
                                    <option value="">Selecione...</option>
                                    <option value="Vendas">Vendas</option>
                                    <option value="Administrativo">Administrativo</option>
                                    <option value="Financeiro">Financeiro</option>
                                    <option value="Técnico">Técnico</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="dataNascimento" class="form-label">Data de Nascimento</label>
                                <input type="date" class="form-control" id="dataNascimento" name="dataNascimento" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tempoEmpresa" class="form-label">Data de Admissão</label>
                                <input type="date" class="form-control" id="tempoEmpresa" name="tempoEmpresa" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="rg" class="form-label">RG</label>
                                <input type="text" class="form-control" id="rg" name="rg">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cpf" class="form-label">CPF</label>
                                <input type="text" class="form-control" id="cpf" name="cpf" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Ativo">Ativo</option>
                                    <option value="ferias">Férias</option>
                                    <option value="linceca">Licença</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="senha" class="form-label">Senha</label>
                                <input type="password" class="form-control" id="senha" name="senha">
                                <small class="text-muted">Deixe em branco para manter a senha atual (edição)</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto do Colaborador</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnSalvarColaborador">Salvar</button>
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
    <script src="js/colaboradores/colaboradores.js"></script>
    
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
