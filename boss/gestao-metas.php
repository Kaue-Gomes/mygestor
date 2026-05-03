<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Metas - Sistema Concessionária</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/gestao-metas.css">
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
            <i class="fas fa-bullseye me-2 fs-5"></i>
            <h5 class="mb-0">Gestão de Metas</h5>
        </div>
        
        <div class="ms-auto d-flex align-items-center">
            <button class="btn btn-sm btn-outline-warning me-2" id="btnAtualizarBD">
                <i class="fas fa-database me-1"></i> Atualizar BD
            </button>
            <button class="btn btn-sm btn-outline-primary me-2" id="btnFiltros">
                <i class="fas fa-filter me-1"></i> Filtros
            </button>
            <button class="btn btn-sm btn-primary-custom btn-custom me-3" id="btnAdicionarMeta">
                <i class="fas fa-plus me-1"></i> Nova Meta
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
            <div class="sidebar-item">
                <a href="colaboradores"><i class="fas fa-users me-2"></i> <span>Colaboradores</span></a>
            </div>
            <div class="sidebar-item">
                <a href="gestao-colaboradores"><i class="fas fa-user-cog me-2"></i> <span>Gestão de Colaboradores</span></a>
            </div>
            <div class="sidebar-item">
                <a href="estoque"><i class="fas fa-car me-2"></i> <span>Estoque</span></a>
            </div>
            <div class="sidebar-item active">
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
            <h2 class="fw-bold mb-2" style="color: var(--primary-color);">Gestão de Metas</h2>
            <p class="text-muted mb-0">Configure e gerencie as metas de vendas e receita</p>
        </div>

        <!-- Estatísticas Rápidas -->
        <section class="analytics-section fade-in">
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="totalMetas">--</h3>
                            <p class="stat-label">Total de Metas</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="metasAtivas">--</h3>
                            <p class="stat-label">Metas Ativas</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="metaVendasAtual">--</h3>
                            <p class="stat-label">Meta de Vendas Atual</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="metaReceitaAtual">--</h3>
                            <p class="stat-label">Meta de Receita Atual</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tabela de Metas -->
        <section class="analytics-section fade-in">
            <div class="data-table">
                <div class="chart-header">
                    <h5 class="chart-title">Metas Configuradas</h5>
                    <div class="chart-actions">
                        <button class="btn btn-sm btn-outline-secondary" id="btnExportar">
                            <i class="fas fa-download me-1"></i>Exportar
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0" id="tabelaMetas">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Vendedor</th>
                                <th>Período</th>
                                <th>Meta de Vendas</th>
                                <th>Meta de Receita</th>
                                <th>Tempo Médio Estoque</th>
                                <th>Status</th>
                                <th>Criado em</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Conteúdo injetado pelo JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <!-- Modal Adicionar/Editar Meta -->
    <div class="modal fade" id="modalMeta" tabindex="-1" aria-labelledby="modalMetaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalMetaLabel">Nova Meta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formMeta">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipoMeta" class="form-label">Tipo de Meta</label>
                                <select class="form-select" id="tipoMeta" name="tipoMeta" required>
                                    <option value="">Selecione o tipo</option>
                                    <option value="global">Meta Global (Para Todos)</option>
                                    <option value="individual">Meta Individual (Vendedor Específico)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="periodo" class="form-label">Período</label>
                                <select class="form-select" id="periodo" name="periodo" required>
                                    <option value="">Selecione o período</option>
                                    <option value="diario">Diário</option>
                                    <option value="semanal">Semanal</option>
                                    <option value="mensal">Mensal</option>
                                    <option value="trimestral">Trimestral</option>
                                    <option value="semestral">Semestral</option>
                                    <option value="anual">Anual</option>
                                </select>
                            </div>
                        </div>
                        <div class="row" id="vendedorRow" style="display: none;">
                            <div class="col-md-12 mb-3">
                                <label for="vendedor" class="form-label">Vendedor</label>
                                <select class="form-select" id="vendedor" name="vendedor">
                                    <option value="">Selecione um vendedor</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="metaVendas" class="form-label">Meta de Vendas</label>
                                <input type="number" class="form-control" id="metaVendas" name="metaVendas" min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="metaReceita" class="form-label">Meta de Receita (R$)</label>
                                <input type="number" class="form-control" id="metaReceita" name="metaReceita" min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tempoMedioEstoque" class="form-label">Tempo Médio de Estoque (dias)</label>
                                <input type="number" class="form-control" id="tempoMedioEstoque" name="tempoMedioEstoque" min="1" placeholder="Ex: 30 dias">
                                <small class="form-text text-muted">Tempo médio que um veículo deve ficar no estoque antes de ser vendido</small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnSalvarMeta">Salvar Meta</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div class="modal fade" id="modalConfirmacao" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Ação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="mensagemConfirmacao">Tem certeza que deseja realizar esta ação?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmarAcao">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../../js/auth.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/gestao-metas/gestao-metas.js"></script>
    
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
