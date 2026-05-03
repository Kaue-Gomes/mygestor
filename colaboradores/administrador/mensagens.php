<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor - Sistema de Mensagens</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mensagens.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../../assets/img/android-chrome-192x192.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
</head>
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
                    <i class="fas fa-envelope me-2"></i>
                    <h5 class="mb-0 d-none d-md-block">Sistema de Mensagens</h5>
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
                    <div class="sidebar-item">
                        <a href="relatorios"><i class="fas fa-chart-bar me-2"></i> <span>Relatórios</span></a>
                    </div>
                    <div class="sidebar-item active">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="animated fadeIn">Sistema de Mensagens</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovaMensagem">
                        <i class="fas fa-plus me-2"></i>Nova Mensagem
                    </button>
                </div>

                <!-- Cards de Estatísticas -->
                <div class="row mb-4 g-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Total de Mensagens</h6>
                                    <h3 class="mb-0 fw-bold text-primary" id="totalMensagens">0</h3>
                                </div>
                                <div class="stats-icon" style="background: rgba(37, 99, 235, 0.1);">
                                    <i class="fas fa-envelope fa-lg text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Mensagens Ativas</h6>
                                    <h3 class="mb-0 fw-bold text-success" id="mensagensAtivas">0</h3>
                                </div>
                                <div class="stats-icon" style="background: rgba(16, 185, 129, 0.1);">
                                    <i class="fas fa-check-circle fa-lg text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Aniversariantes</h6>
                                    <h3 class="mb-0 fw-bold text-warning" id="aniversariantes">0</h3>
                                </div>
                                <div class="stats-icon" style="background: rgba(245, 158, 11, 0.1);">
                                    <i class="fas fa-birthday-cake fa-lg text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Período Ativo</h6>
                                    <h3 class="mb-0 fw-bold text-info" id="periodoAtivo">0 dias</h3>
                                </div>
                                <div class="stats-icon" style="background: rgba(6, 182, 212, 0.1);">
                                    <i class="fas fa-clock fa-lg text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabela de Mensagens -->
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-header bg-gradient-primary text-white border-0 d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-list me-2"></i>Mensagens Configuradas
                        </h6>
                        <div class="input-group input-group-sm" style="width: 300px;">
                            <input type="text" id="searchMessages" class="form-control" placeholder="Pesquisar mensagens...">
                            <button class="btn btn-light" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="messagesTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Título</th>
                                        <th>Destinatários</th>
                                        <th>Período</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="messagesTableBody">
                                    <!-- Mensagens serão carregadas aqui -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Nova Mensagem -->
    <div class="modal fade" id="modalNovaMensagem" tabindex="-1" aria-labelledby="modalNovaMensagemLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                    <h5 class="modal-title" id="modalNovaMensagemLabel">
                        <i class="fas fa-plus me-2"></i>Nova Mensagem
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formNovaMensagem">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tipo de Mensagem</label>
                                <select class="form-select" id="tipoMensagem" name="tipo" required>
                                    <option value="">Selecione o tipo</option>
                                    <option value="aniversario">🎂 Mensagem de Aniversário</option>
                                    <option value="geral">📢 Mensagem Geral</option>
                                    <option value="promocao">🏷️ Promoção</option>
                                    <option value="manutencao">🔧 Manutenção</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Título da Mensagem</label>
                                <input type="text" class="form-control" id="tituloMensagem" name="titulo" required placeholder="Ex: Feliz Aniversário!">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Conteúdo da Mensagem</label>
                            <textarea class="form-control" id="conteudoMensagem" name="conteudo" rows="4" required placeholder="Digite o conteúdo da mensagem..."></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Destinatários</label>
                                <select class="form-select" id="destinatarios" name="destinatarios" required>
                                    <option value="">Selecione os destinatários</option>
                                    <option value="todos">👥 Todos os usuários</option>
                                    <option value="clientes">👤 Apenas clientes</option>
                                    <option value="vendedores">👨‍💼 Apenas vendedores</option>
                                    <option value="administradores">👨‍💻 Apenas administradores</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Período de Duração</label>
                                <select class="form-select" id="periodoDuracao" name="periodo" required>
                                    <option value="">Selecione o período</option>
                                    <option value="1">1 dia</option>
                                    <option value="7">1 semana</option>
                                    <option value="30">1 mês</option>
                                    <option value="90">3 meses</option>
                                    <option value="365">1 ano</option>
                                    <option value="permanente">Permanente</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Data de Início</label>
                                <input type="date" class="form-control" id="dataInicio" name="data_inicio" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Data de Fim</label>
                                <input type="date" class="form-control" id="dataFim" name="data_fim">
                                <small class="text-muted">Deixe em branco se for permanente</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="mensagemAtiva" name="ativa" checked>
                                <label class="form-check-label" for="mensagemAtiva">
                                    Mensagem ativa
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-primary" id="btnSalvarMensagem">
                        <i class="fas fa-save me-2"></i>Salvar Mensagem
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="js/mensagens/mensagens.js"></script>
    <script src="js/scriptadmin.js"></script>
</body>
</html>
