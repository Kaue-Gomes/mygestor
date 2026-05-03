<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Estoque - Sistema Concessionária</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/estoque.css">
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
            <i class="fas fa-car me-2 fs-5"></i>
            <h5 class="mb-0">Gestão de Estoque</h5>
        </div>
        
        <div class="ms-auto d-flex align-items-center">
            <button class="btn btn-sm btn-success me-3" id="btnAdicionarVeiculo">
                <i class="fas fa-plus me-1"></i> Adicionar Veículo
            </button>
            <div class="dropdown me-3">
                <button class="btn btn-sm dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-1"></i> Filtros
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#" data-filter="todos"><i class="fas fa-list me-2"></i>Todos</a></li>
                    <li><a class="dropdown-item" href="#" data-filter="carros"><i class="fas fa-car me-2"></i>Carros</a></li>
                    <li><a class="dropdown-item" href="#" data-filter="motos"><i class="fas fa-motorcycle me-2"></i>Motos</a></li>
                    <li><a class="dropdown-item" href="#" data-filter="vendidos"><i class="fas fa-check-circle me-2"></i>Vendidos</a></li>
                    <li><a class="dropdown-item" href="#" data-filter="disponiveis"><i class="fas fa-clock me-2"></i>Disponíveis</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#" id="btnFiltros"><i class="fas fa-cog me-2"></i>Filtros Avançados</a></li>
                </ul>
            </div>
            <button class="btn btn-sm btn-primary-custom btn-custom me-3">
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
            <div class="sidebar-item active">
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
            <h2 class="fw-bold mb-2" style="color: var(--primary-color);">Gestão de Estoque</h2>
            <p class="text-muted mb-0">Controle completo do inventário de veículos da concessionária</p>
        </div>

        <!-- Stats Cards -->
        <section class="analytics-section fade-in">
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="totalVeiculos">0</h3>
                            <p class="stat-label">Total de Veículos</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="disponiveis">0</h3>
                            <p class="stat-label">Disponíveis</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="vendidos">0</h3>
                            <p class="stat-label">Vendidos</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="valorTotal">R$ 0</h3>
                            <p class="stat-label">Valor Total</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Charts Section -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Análise do Estoque</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h5 class="chart-title">Distribuição por Tipo</h5>
                        </div>
                        <canvas id="tipoVeiculosChart" height="300"></canvas>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h5 class="chart-title">Valor por Marca</h5>
                        </div>
                        <canvas id="valorMarcaChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <!-- Inventory Table -->
        <section class="analytics-section fade-in">
            <h3 class="section-title">Inventário Completo</h3>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-12">
                    <div class="data-table">
                        <div class="chart-header d-flex justify-content-between align-items-center">
                            <h5 class="chart-title mb-0">Todos os Veículos</h5>
                            <div class="d-flex align-items-center">
                                <div class="input-group me-3" style="width: 300px;">
                                    <input type="text" class="form-control" id="pesquisaVeiculo" placeholder="Pesquisar veículo...">
                                    <button class="btn btn-outline-secondary" type="button" id="btnPesquisar">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                                <button class="btn btn-sm btn-outline-primary me-2" id="btnFiltrosAvancados">
                                    <i class="fas fa-filter me-1"></i>Filtros Avançados
                                </button>
                                <button class="btn btn-sm btn-primary-custom" id="btnAdicionarVeiculo">
                                    <i class="fas fa-plus me-1"></i>Novo Veículo
                                </button>
                            </div>
                        </div>
                        
                        <!-- Filtros Avançados (inicialmente oculto) -->
                        <div class="filtros-avancados mb-3" id="filtrosAvancados" style="display: none;">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title mb-3">Filtros Avançados</h6>
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">Marca</label>
                                            <select class="form-select" id="filtroMarca">
                                                <option value="">Todas as marcas</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Modelo</label>
                                            <select class="form-select" id="filtroModelo">
                                                <option value="">Todos os modelos</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Ano Mínimo</label>
                                            <input type="number" class="form-control" id="filtroAnoMin" placeholder="Ex: 2010">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Ano Máximo</label>
                                            <input type="number" class="form-control" id="filtroAnoMax" placeholder="Ex: 2024">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Status</label>
                                            <select class="form-select" id="filtroStatus">
                                                <option value="">Todos</option>
                                                <option value="disponivel">Disponível</option>
                                                <option value="vendido">Vendido</option>
                                                <option value="reservado">Reservado</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Valor Mínimo</label>
                                            <input type="number" class="form-control" id="filtroValorMin" placeholder="R$ 0,00">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Valor Máximo</label>
                                            <input type="number" class="form-control" id="filtroValorMax" placeholder="R$ 0,00">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Tipo de Veículo</label>
                                            <select class="form-select" id="filtroTipo">
                                                <option value="">Todos</option>
                                                <option value="carro">Carro</option>
                                                <option value="moto">Moto</option>
                                                <option value="caminhao">Caminhão</option>
                                                <option value="utilitario">Utilitário</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Combustível</label>
                                            <select class="form-select" id="filtroCombustivel">
                                                <option value="">Todos</option>
                                                <option value="gasolina">Gasolina</option>
                                                <option value="etanol">Etanol</option>
                                                <option value="flex">Flex</option>
                                                <option value="diesel">Diesel</option>
                                                <option value="eletrico">Elétrico</option>
                                                <option value="hibrido">Híbrido</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex justify-content-end">
                                                <button class="btn btn-outline-secondary me-2" id="btnLimparFiltros">
                                                    <i class="fas fa-times me-1"></i>Limpar Filtros
                                                </button>
                                                <button class="btn btn-primary" id="btnAplicarFiltros">
                                                    <i class="fas fa-check me-1"></i>Aplicar Filtros
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Veículo</th>
                                        <th>Marca/Modelo</th>
                                        <th>Ano</th>
                                        <th>KM</th>
                                        <th>Valor Compra</th>
                                        <th>Valor Venda</th>
                                        <th>Status</th>
                                        <th>Tempo Estoque</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="estoqueTable">
                                    <!-- Conteúdo será carregado dinamicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Modal de Detalhes do Veículo -->
    <div class="modal fade" id="modalDetalhesVeiculo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-car me-2"></i>
                        Detalhes do Veículo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body" id="modalVeiculoContent">
                    <!-- Conteúdo será preenchido dinamicamente -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary" id="btnEditarVeiculo">
                        <i class="fas fa-edit me-1"></i>Editar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Filtros Avançados -->
    <div class="modal fade" id="modalFiltrosAvancados" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-filter me-2"></i>
                        Filtros Avançados
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <form id="formFiltrosAvancados">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="filtroMarca" class="form-label">Marca</label>
                                <select class="form-select" id="filtroMarca" name="filtroMarca">
                                    <option value="">Todas as marcas</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="filtroTipo" class="form-label">Tipo</label>
                                <select class="form-select" id="filtroTipo" name="filtroTipo">
                                    <option value="">Todos os tipos</option>
                                    <option value="carro">Carro</option>
                                    <option value="moto">Moto</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="filtroStatus" class="form-label">Status</label>
                                <select class="form-select" id="filtroStatus" name="filtroStatus">
                                    <option value="">Todos os status</option>
                                    <option value="NAO VENDIDO">Disponível</option>
                                    <option value="VENDIDO">Vendido</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="filtroCombustivel" class="form-label">Combustível</label>
                                <select class="form-select" id="filtroCombustivel" name="filtroCombustivel">
                                    <option value="">Todos os combustíveis</option>
                                    <option value="FLEX">FLEX</option>
                                    <option value="GASOLINA">GASOLINA</option>
                                    <option value="HIBRIDO">HÍBRIDO</option>
                                    <option value="ELETRICO">ELÉTRICO</option>
                                    <option value="ETANOL">ETANOL</option>
                                    <option value="ALCOOL">ÁLCOOL</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="filtroAnoMin" class="form-label">Ano Mínimo</label>
                                <input type="number" class="form-control" id="filtroAnoMin" name="filtroAnoMin" min="1900" max="2030">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="filtroAnoMax" class="form-label">Ano Máximo</label>
                                <input type="number" class="form-control" id="filtroAnoMax" name="filtroAnoMax" min="1900" max="2030">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="filtroValorMin" class="form-label">Valor Mínimo</label>
                                <input type="number" class="form-control" id="filtroValorMin" name="filtroValorMin" step="0.01">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="filtroValorMax" class="form-label">Valor Máximo</label>
                                <input type="number" class="form-control" id="filtroValorMax" name="filtroValorMax" step="0.01">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="filtroKM" class="form-label">Quilometragem Máxima</label>
                                <input type="number" class="form-control" id="filtroKM" name="filtroKM">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="filtroCor" class="form-label">Cor</label>
                                <input type="text" class="form-control" id="filtroCor" name="filtroCor">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-outline-secondary" id="btnLimparFiltros">
                        <i class="fas fa-eraser me-1"></i>Limpar Filtros
                    </button>
                    <button type="button" class="btn btn-primary" id="btnAplicarFiltros">
                        <i class="fas fa-filter me-1"></i>Aplicar Filtros
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Adicionar/Editar Veículo -->
    <div class="modal fade" id="modalVeiculo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalVeiculoTitle">Adicionar Novo Veículo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <form id="formVeiculo">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="marca" class="form-label">Marca</label>
                                <input type="text" class="form-control" id="marca" name="marca" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modelo" class="form-label">Modelo</label>
                                <input type="text" class="form-control" id="modelo" name="modelo" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="tipo" class="form-label">Tipo</label>
                                <select class="form-select" id="tipo" name="tipo" required>
                                    <option value="">Selecione...</option>
                                    <option value="carro">Carro</option>
                                    <option value="moto">Moto</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="ano" class="form-label">Ano</label>
                                                                        <input type="text" class="form-control" id="ano" name="ano" required placeholder="Ano (ex: 2020 ou 2020/2021)">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="cor" class="form-label">Cor</label>
                                <input type="text" class="form-control" id="cor" name="cor" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="km" class="form-label">Quilometragem</label>
                                <input type="number" class="form-control" id="km" name="km" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="combustivel" class="form-label">Combustível</label>
                                <select class="form-select" id="combustivel" name="combustivel" required>
                                    <option value="">Selecione...</option>
                                    <option value="FLEX">FLEX</option>
                                    <option value="GASOLINA">GASOLINA</option>
                                    <option value="HIBRIDO">HÍBRIDO</option>
                                    <option value="ELETRICO">ELÉTRICO</option>
                                    <option value="ETANOL">ETANOL</option>
                                    <option value="ALCOOL">ÁLCOOL</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="valorCompra" class="form-label">Valor de Compra</label>
                                <input type="number" class="form-control" id="valorCompra" name="valorCompra" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="valorVenda" class="form-label">Valor de Venda</label>
                                <input type="number" class="form-control" id="valorVenda" name="valorVenda" step="0.01" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="placa" class="form-label">Placa</label>
                                <input type="text" class="form-control" id="placa" name="placa" maxlength="10">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="categoria" class="form-label">Categoria</label>
                                <input type="text" class="form-control" id="categoria" name="categoria">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="comentario" class="form-label">Comentários</label>
                            <textarea class="form-control" id="comentario" name="comentario" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto do Veículo</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnSalvarVeiculo">Salvar</button>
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
    <script src="js/configuracoes/aplicar_configuracoes.js"></script>
    <script src="js/estoque/estoque.js"></script>
    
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
