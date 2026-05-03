<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Colaboradores - Sistema Concessionária</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/gestao-colaboradores.css">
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
            <i class="fas fa-user-cog me-2 fs-5"></i>
            <h5 class="mb-0">Gestão de Colaboradores</h5>
        </div>
        
        <div class="ms-auto d-flex align-items-center">
            <button class="btn btn-sm btn-outline-primary me-2" id="btnFiltros">
                <i class="fas fa-filter me-1"></i> Filtros
            </button>
            <button class="btn btn-sm btn-primary-custom btn-custom me-3" id="btnAdicionarColaborador">
                <i class="fas fa-user-plus me-1"></i> Novo Colaborador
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
            <div class="sidebar-item active">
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
            <h2 class="fw-bold mb-2">Gestão de Colaboradores</h2>
            <p class="text-muted mb-0">Gerencie todos os colaboradores do sistema</p>
        </div>

        <!-- Estatísticas Rápidas -->
        <section class="analytics-section fade-in">
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="totalColaboradores">--</h3>
                            <p class="stat-label">Total de Colaboradores</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-success">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="colaboradoresAtivos">--</h3>
                            <p class="stat-label">Colaboradores Ativos</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-warning">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="administradores">--</h3>
                            <p class="stat-label">Administradores</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-info">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="usuarios">--</h3>
                            <p class="stat-label">Vendedores</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tabela de Colaboradores -->
        <section class="data-section fade-in">
            <div class="data-table">
                <div class="table-header d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Lista de Colaboradores</h5>
                    <div class="table-actions">
                        <button class="btn btn-sm btn-outline-secondary me-2" id="btnExportar">
                            <i class="fas fa-download me-1"></i> Exportar
                        </button>
                        <button class="btn btn-sm btn-outline-primary" id="btnImportar">
                            <i class="fas fa-upload me-1"></i> Importar
                        </button>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Colaborador</th>
                                <th>E-mail</th>
                                <th>Departamento</th>
                                <th>Tipo</th>
                                <th>Status</th>
                                <th>Data de Admissão</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="colaboradoresTable">
                            <!-- Dados carregados dinamicamente -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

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
                                <label for="nome" class="form-label">Nome Completo *</label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">E-mail *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="text" class="form-control" id="telefone" name="telefone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="departamento" class="form-label">Departamento *</label>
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
                                <label for="tipo" class="form-label">Tipo de Usuário *</label>
                                <select class="form-select" id="tipo" name="tipo" required>
                                    <option value="">Selecione...</option>
                                    <option value="administrador">Administrador</option>
                                    <option value="usuario">Vendedor</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Ativo">Ativo</option>
                                    <option value="ferias">Férias</option>
                                    <option value="licenca">Licença</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="dataNascimento" class="form-label">Data de Nascimento</label>
                                <input type="date" class="form-control" id="dataNascimento" name="dataNascimento">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="dataAdmissao" class="form-label">Data de Admissão *</label>
                                <input type="date" class="form-control" id="dataAdmissao" name="dataAdmissao" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="rg" class="form-label">RG</label>
                                <input type="text" class="form-control" id="rg" name="rg">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cpf" class="form-label">CPF *</label>
                                <input type="text" class="form-control" id="cpf" name="cpf" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="senha" class="form-label">Senha *</label>
                                <input type="password" class="form-control" id="senha" name="senha" required>
                                <small class="text-muted">Mínimo 6 caracteres</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirmarSenha" class="form-label">Confirmar Senha *</label>
                                <input type="password" class="form-control" id="confirmarSenha" name="confirmarSenha" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto do Colaborador</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        </div>
                        
                        <div class="mb-3">
                            <label for="observacoes" class="form-label">Observações</label>
                            <textarea class="form-control" id="observacoes" name="observacoes" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnSalvarColaborador">
                        <i class="fas fa-save me-2"></i>Salvar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detalhes do Colaborador -->
    <div class="modal fade" id="modalDetalhesColaborador" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalhes do Colaborador</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body" id="modalColaboradorContent">
                    <!-- Conteúdo carregado dinamicamente -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary" id="btnEditarColaborador">
                        <i class="fas fa-edit me-2"></i>Editar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Filtros -->
    <div class="modal fade" id="modalFiltros" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filtros</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <form id="formFiltros">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="filtroDepartamento" class="form-label">Departamento</label>
                                <select class="form-select" id="filtroDepartamento" name="departamento">
                                    <option value="">Todos</option>
                                    <option value="Vendas">Vendas</option>
                                    <option value="Administrativo">Administrativo</option>
                                    <option value="Financeiro">Financeiro</option>
                                    <option value="Técnico">Técnico</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="filtroTipo" class="form-label">Tipo</label>
                                <select class="form-select" id="filtroTipo" name="tipo">
                                    <option value="">Todos</option>
                                    <option value="administrador">Administrador</option>
                                    <option value="usuario">Vendedor</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="filtroStatus" class="form-label">Status</label>
                                <select class="form-select" id="filtroStatus" name="status">
                                    <option value="">Todos</option>
                                    <option value="Ativo">Ativo</option>
                                    <option value="ferias">Férias</option>
                                    <option value="licenca">Licença</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="filtroData" class="form-label">Data de Admissão</label>
                                <input type="date" class="form-control" id="filtroData" name="dataAdmissao">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-outline-secondary" id="btnLimparFiltros">
                        <i class="fas fa-undo me-2"></i>Limpar
                    </button>
                    <button type="button" class="btn btn-primary" id="btnAplicarFiltros">
                        <i class="fas fa-filter me-2"></i>Aplicar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../../js/auth.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/configuracoes/aplicar_configuracoes.js"></script>
    <script src="js/gestao-colaboradores/gestao-colaboradores.js"></script>
    

</body>
</html>
