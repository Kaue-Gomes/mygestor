<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor - Veículos</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/veiculos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../../assets/img/android-chrome-192x192.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">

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
                    <i class="fas fa-car me-2"></i>
                    <h5 class="mb-0 d-none d-md-block">Veículos</h5>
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
                    <div class="sidebar-item active">
                        <a href="veiculos"><i class="fas fa-car me-2"></i> <span>Veículos</span></a>
                    </div>
                    <div class="sidebar-item">
                        <a href="uploads"><i class="fas fa-upload me-2"></i> <span>Uploads</span></a>
                    </div>
                    <div class="sidebar-item">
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
               

                <!-- Estatísticas -->
                <div class="row mb-4 g-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Total de Veículos</h6>
                                    <h3 class="mb-0 fw-bold text-primary" id="total-veiculos"></h3>
                                    <small class="text-muted">Em estoque</small>
                                </div>
                                <div class="stats-icon" style="background: rgba(37, 99, 235, 0.1);">
                                    <i class="fas fa-car fa-lg text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Disponíveis</h6>
                                    <h3 class="mb-0 fw-bold text-success" id="veiculos-disponiveis"></h3>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>72% do total
                                    </small>
                                </div>
                                <div class="stats-icon" style="background: rgba(5, 150, 105, 0.1);">
                                    <i class="fas fa-check-circle fa-lg text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Vendidos</h6>
                                    <h3 class="mb-0 fw-bold text-info" id="veiculos-vendidos"></h3>
                                    <small class="text-info">Este mês</small>
                                </div>
                                <div class="stats-icon" style="background: rgba(6, 182, 212, 0.1);">
                                    <i class="fas fa-handshake fa-lg text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Valor Médio</h6>
                                    <h3 class="mb-0 fw-bold text-warning" id="valor-medio">R$ </h3>
                                    <small class="text-muted">Por veículo</small>
                                </div>
                                <div class="stats-icon" style="background: rgba(245, 158, 11, 0.1);">
                                    <i class="fas fa-dollar-sign fa-lg text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Abas -->
                <ul class="nav nav-tabs mb-4" id="viewTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="btnGrid" data-bs-toggle="tab" data-bs-target="#grid-view" type="button" role="tab">
                            <i class="fas fa-th-large me-2"></i>Visualização em Grade
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="btnList" data-bs-toggle="tab" data-bs-target="#list-view" type="button" role="tab">
                            <i class="fas fa-list me-2"></i>Lista Detalhada
                        </button>
                    </li>
                </ul>

                <!-- Conteúdo das Abas -->
                <div class="tab-content" id="viewTabsContent">
                    <!-- Grid View -->
                    <div class="tab-pane fade show active" id="grid-view" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="input-group">
                                    <input type="text" id="searchVehicles" class="form-control" placeholder="Pesquisar veículos por marca, modelo ou ano...">
                                    <button class="btn btn-outline-secondary" type="button">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                           
                        </div>

                        <div class="row g-4" id="vehiclesGrid">
                            <!-- Veículos serão carregados aqui -->
                        </div>
                    </div>

                    <!-- List View -->
                    <div class="tab-pane fade" id="list-view" role="tabpanel">
                        <div class="card shadow-sm border-0 rounded-lg">
                            <div class="card-header bg-gradient-primary text-white border-0 d-flex justify-content-between align-items-center py-3">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-list me-2"></i>Lista Completa de Veículos
                                </h6>
                                <div class="input-group input-group-sm" style="width: 300px;">
                                    <input type="text" id="searchVehiclesList" class="form-control" placeholder="Pesquisar na lista...">
                                    <button class="btn btn-light" type="button">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0" id="vehiclesTable">
                                        <thead class="table-light">
                                            <tr>
                                                    <th>Foto</th>
                                                    <th>Veículo</th>
                                                    <th>Ano</th>
                                                    <th>Combustível</th>
                                                    <th>KM</th>
                                                    <th>Preço</th>
                                                    <th>Status</th>
                                                    <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="vehiclesTableBody">
                                            <!-- Linhas serão carregadas aqui -->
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

    <!-- Modal Detalhes do Veículo -->
    <div class="modal fade" id="modalVehicleDetails" tabindex="-1" aria-labelledby="modalVehicleDetailsLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                    <h5 class="modal-title" id="modalVehicleDetailsLabel">
                        <i class="fas fa-car me-2"></i>Detalhes do Veículo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="vehicleDetailsContent">
                    <!-- Conteúdo será carregado dinamicamente -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Fechar
                    </button>
                    <button type="button" class="btn btn-primary" id="btnEditFromDetails">
                        <i class="fas fa-edit me-2"></i>Editar Veículo
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Edição de Veículo -->
    <div class="modal fade" id="modalEditVehicle" tabindex="-1" aria-labelledby="modalEditVehicleLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-gradient-warning text-dark">
                    <h5 class="modal-title" id="modalEditVehicleLabel">
                        <i class="fas fa-edit me-2"></i>Editar Veículo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formEditVehicle">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editMarca" class="form-label">Marca *</label>
                                    <input type="text" class="form-control" id="editMarca" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editModelo" class="form-label">Modelo *</label>
                                    <input type="text" class="form-control" id="editModelo" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editAno" class="form-label">Ano *</label>
                                    <input type="text" class="form-control" id="editAno" required placeholder="Ano (ex: 2020 ou 2020/2021)">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editCor" class="form-label">Cor</label>
                                    <input type="text" class="form-control" id="editCor">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editCombustivel" class="form-label">Combustível</label>
                                    <select class="form-select" id="editCombustivel">
                                        <option value="">Selecione...</option>
                                        <option value="Gasolina">Gasolina</option>
                                        <option value="Etanol">Etanol</option>
                                        <option value="Flex">Flex</option>
                                        <option value="Diesel">Diesel</option>
                                        <option value="Elétrico">Elétrico</option>
                                        <option value="Híbrido">Híbrido</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editKm" class="form-label">Quilometragem</label>
                                    <input type="number" class="form-control" id="editKm" min="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editPlaca" class="form-label">Placa</label>
                                    <input type="text" class="form-control" id="editPlaca">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editTipo" class="form-label">Tipo</label>
                                    <select class="form-select" id="editTipo">
                                        <option value="">Selecione...</option>
                                        <option value="carro">Carro</option>
                                        <option value="moto">Moto</option>
                                        <option value="caminhao">Caminhão</option>
                                        <option value="van">Van</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editValorCompra" class="form-label">Valor de Compra</label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="number" class="form-control" id="editValorCompra" min="0" step="0.01">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editValorVenda" class="form-label">Valor de Venda</label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="number" class="form-control" id="editValorVenda" min="0" step="0.01">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editStatus" class="form-label">Status</label>
                                    <select class="form-select" id="editStatus">
                                        <option value="DISPONIVEL">Disponível</option>
                                        <option value="VENDIDO">Vendido</option>
                                        <option value="RESERVADO">Reservado</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editNovaFoto" class="form-label">Nova Foto (opcional)</label>
                                    <input type="file" class="form-control" id="editNovaFoto" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Atual</label>
                            <div id="editFotoPreview" class="text-center p-3 border rounded">
                                <small class="text-muted">Carregando...</small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-success" onclick="saveVehicleEdit()">
                        <i class="fas fa-save me-2"></i>Salvar Alterações
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="js/veiculos/veiculos.js"></script>
    <script src="js/scriptadmin.js"></script>
    
</body>
</html>
