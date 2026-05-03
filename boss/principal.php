
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Minimalista</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    
</head>
<body>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Header -->
            <header class="main-header">
                <!-- Botão para telas maiores -->
                <button id="sidebarToggle" class="btn btn-sm me-3 d-none d-md-block">
                    <i class="fas fa-bars"></i>
                </button>
            
                <!-- Botão para telas menores -->
                <button id="mobileToggle" class="btn btn-sm me-3 d-block d-md-none">
                    <i class="fas fa-bars"></i>
                </button>
            
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-line me-2"></i>
                    <h5 class="mb-0 d-none d-md-block">Visão geral</h5>
                    
                </div>
                <div class="ms-auto d-flex align-items-center">
                    <div class="dropdown me-3">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="periodDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-calendar-alt me-1"></i> Últimos 7 dias
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="periodDropdown">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-calendar-day me-2"></i>Hoje</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-calendar-week me-2"></i>Últimos 7 dias</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-calendar-alt me-2"></i>Este mês</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-calendar me-2"></i>Este ano</a></li>
                        </ul>
                    </div>
                    <button class="btn btn-sm btn-primary me-3">
                        <i class="fas fa-download me-1"></i> Exportar
                    </button>
                    <button class="btn btn-sm theme-switch" id="themeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
            </header>
        
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-items mt-2">
                    <div class="sidebar-item active">
                        <a href="principal"><i class="fas fa-home me-2"></i> <span>Visão Geral</span></a>
                    </div>
                    <div class="sidebar-item">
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
            <div class="content" id="content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="animated fadeIn">Visão geral</h4>
                    
                    
                </div>
        

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card animated fadeIn">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1">Faturamento</p>
                                        <h4 id="faturamento" class="mb-0">8,942</h4>
                                    </div>
                                    <div class="bg-primary bg-opacity-10 rounded p-2">
                                        <i class="fas fa-eye text-primary"></i>
                                    </div>
                                </div>
                                <p class="mt-2 mb-0 text-success">
                                    <i class="fas fa-arrow-up"></i> 12.5%
                                    <small  class="text-muted ms-1">vs. semana anterior</small>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card animated fadeIn " style="animation-delay: 0.1s">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1">Novos Usuários</p>
                                        <h4 id="clientes" class="mb-0">1,342</h4>
                                    </div>
                                    <div class="bg-success bg-opacity-10 rounded p-2">
                                        <i class="fas fa-user-plus text-success"></i>
                                    </div>
                                </div>
                                <p class="mt-2 mb-0 text-success">
                                    <i class="fas fa-arrow-up"></i> 8.2%
                                    <small class="text-muted ms-1">vs. semana anterior</small>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card animated fadeIn" style="animation-delay: 0.2s">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1">Receita</p>
                                        <h4 id="receita" class="mb-0">R$ 42.5k</h4>
                                    </div>
                                    <div class="bg-info bg-opacity-10 rounded p-2">
                                        <i class="fas fa-dollar-sign text-info"></i>
                                    </div>
                                </div>
                                <p class="mt-2 mb-0 text-danger">
                                    <i class="fas fa-arrow-down"></i> 3.1%
                                    <small class="text-muted ms-1">vs. semana anterior</small>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="card animated fadeIn" style="animation-delay: 0.3s">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1">Taxa de Conversão</p>
                                        <h4 id="conversao" class="mb-0">4.8%</h4>
                                    </div>
                                    <div class="bg-warning bg-opacity-10 rounded p-2">
                                        <i class="fas fa-chart-pie text-warning"></i>
                                    </div>
                                </div>
                                <p class="mt-2 mb-0 text-success">
                                    <i class="fas fa-arrow-up"></i> 1.2%
                                    <small class="text-muted ms-1">vs. semana anterior</small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-3 mb-4"> 
    <div class="col-lg-8">
        <div class="card h-100 animated fadeIn" style="animation-delay: 0.4s">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Tendência de Vendas</h6>
             <div id="agrupamentoBtns">
  <button class="btn btn-sm btn-outline-secondary" data-group="diario">Diário</button>
  <button class="btn btn-sm btn-outline-secondary" data-group="semanal">Semanal</button>
  <button class="btn btn-sm btn-outline-secondary" data-group="mensal">Mensal</button>
</div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100 animated fadeIn" style="animation-delay: 0.5s">
            <div class="card-header bg-transparent border-0">
                <h6 class="mb-0">Formas de pagamento</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div class="chart-container" style="height: 220px; width: 220px;">
                    <canvas id="trafficChart"></canvas>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <div class="row text-center">
                    <div class="col-3">
                        <div class="d-flex flex-column">
                            <span style="width: 10px; height: 10px; background-color: #0d6efd;" class="rounded-circle mx-auto"></span>
                            <small class="text-muted">Financiado</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="d-flex flex-column">
                            <span style="width: 10px; height: 10px; background-color: #6610f2;" class="rounded-circle mx-auto"></span>
                            <small class="text-muted">Dinheiro</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="d-flex flex-column">
                            <span style="width: 10px; height: 10px; background-color: #6f42c1;" class="rounded-circle mx-auto"></span>
                            <small class="text-muted">Cartão</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="d-flex flex-column">
                            <span style="width: 10px; height: 10px; background-color: #d63384;" class="rounded-circle mx-auto"></span>
                            <small class="text-muted">Pix</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                <!-- Recent Activity -->
              <div class="card mb-4">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="mb-0">Vendas Recentes</h6>
        <div class="d-flex align-items-center gap-2 ms-auto">
            <div class="input-group input-group-sm" style="width: 200px;">
                <span class="input-group-text bg-transparent border-end-0">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Pesquisar...">
            </div>
            <button class="btn btn-sm btn-link">Ver tudo</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="tabelaVendas">
                <thead class="text-muted">
                    <tr>
                        <th class="ps-3">Cliente</th>
                        <th>Veículo</th>
                        <th>Valor</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <!-- Conteúdo dinâmico aqui -->
                </tbody>
            </table>
        </div>
    </div>
</div>

    <div class="modal fade" id="vendaDetalheModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detalhes da Venda</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body" id="modalVendaContent">
        <!-- Conteúdo será preenchido via JS -->
      </div>
    </div>
  </div>
</div>

                    <!-- Calendar & Tasks Section -->
                   <div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Calendário</h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="calendarFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Todos os Eventos
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="calendarFilterDropdown">
                        <li><a class="dropdown-item active" href="#" data-filter="all">Todos os Eventos</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="year">Este Ano</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="month">Este Mês</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="week">Esta Semana</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="today">Hoje</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body" id="calendario-eventos">
                <!-- calendário gerado dinamicamente -->
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
    <div class="card h-100">
        <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Tarefas</h6>
            <button class="btn btn-sm btn-primary toggle-tarefas" type="button">
                <i class="fas fa-plus"></i>
            </button>
        </div>
        <div class="card-body" id="tarefas-container">
            <!-- Tarefas carregadas via JS -->
        </div>
    </div>
</div>

</div>
                </div>
            </div>
        </div>
        <!-- Modal Nova Tarefa -->
<div class="modal fade" id="modalNovaTarefa" tabindex="-1" aria-labelledby="modalNovaTarefaLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formNovaTarefa">
        <div class="modal-header">
          <h5 class="modal-title" id="modalNovaTarefaLabel">Adicionar Nova Tarefa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="nomeTarefa" class="form-label">Nome da Tarefa</label>
            <input type="text" class="form-control" id="nomeTarefa" name="nome_tarefa" required>
          </div>
          <div class="mb-3">
            <label for="dataTarefa" class="form-label">Data</label>
            <input type="date" class="form-control" id="dataTarefa" name="data" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal Novo Evento -->
<div class="modal fade" id="modalNovoEvento" tabindex="-1" aria-labelledby="modalNovoEventoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formNovoEvento">
        <div class="modal-header">
          <h5 class="modal-title" id="modalNovoEventoLabel">Adicionar Novo Evento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="nomeEvento" class="form-label">Nome do Evento</label>
            <input type="text" class="form-control" id="nomeEvento" name="nome_evento" required>
          </div>
          <div class="mb-3">
            <label for="dataEvento" class="form-label">Data</label>
            <input type="date" class="form-control" id="dataEvento" name="data" required>
          </div>
          <div class="mb-3">
            <label for="descricaoEvento" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricaoEvento" name="descricao" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>

        <script src="../../js/auth.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
        <!-- Inclua os scripts das bibliotecas no seu HTML antes do fechamento do </body>: -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Importação dos módulos do dashboard -->
<script type="module" src="js/dashboard/utils.js"></script>
<script type="module" src="js/dashboard/filtroDashboard.js"></script>
<script type="module" src="js/dashboard/graficosDashboard.js"></script>
<script type="module" src="js/dashboard/estatisticasDashboard.js"></script>
<script type="module" src="js/dashboard/vendasManager.js"></script>
<script type="module" src="js/dashboard/tarefasManager.js"></script>
<script type="module" src="js/dashboard/calendarioManager.js"></script>
<script type="module" src="js/dashboard/fab.js"></script>
<script type="module" src="js/dashboard/mainDashboard.js"></script>
<script type="module" src="js/dashboard/vendasRecentesDashboard.js"></script>
<script src="js/scriptdefalt.js"></script>
        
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
