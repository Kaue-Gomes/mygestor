<!DOCTYPE html>
<html lang="pt-br">
<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor Funcionários</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/funcionarios.css">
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
                    <i class="fas fa-users me-2"></i>
                    <h5 class="mb-0 d-none d-md-block ">Funcionários</h5>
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
                    <div class="sidebar-item active">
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
               

                <!-- Métricas Principais -->
                <div class="row mb-4 g-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Total de Funcionários</h6>
                                    <h3 class="mb-0 fw-bold text-primary" id="total-funcionarios">0</h3>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>
                                        <span>+5</span> este mês
                                    </small>
                                </div>
                                <div class="stats-icon" style="background: rgba(37, 99, 235, 0.1);">
                                    <i class="fas fa-users fa-lg text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Funcionários Ativos</h6>
                                    <h3 class="mb-0 fw-bold text-success" id="funcionarios-ativos">42</h3>
                                    <small class="text-muted">
                                        <span>89%</span> do total
                                    </small>
                                </div>
                                <div class="stats-icon" style="background: rgba(5, 150, 105, 0.1);">
                                    <i class="fas fa-user-check fa-lg text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Em Férias</h6>
                                    <h3 class="mb-0 fw-bold text-warning" id="funcionarios-ferias">3</h3>
                                    <small class="text-muted">
                                        <span>6%</span> do total
                                    </small>
                                </div>
                                <div class="stats-icon" style="background: rgba(217, 119, 6, 0.1);">
                                    <i class="fas fa-umbrella-beach fa-lg text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Novos Contratados</h6>
                                    <h3 class="mb-0 fw-bold text-info" id="novos-funcionarios">5</h3>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>
                                        <span>+2</span> vs mês anterior
                                    </small>
                                </div>
                                <div class="stats-icon" style="background: rgba(6, 182, 212, 0.1);">
                                    <i class="fas fa-user-plus fa-lg text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Abas -->
                <ul class="nav nav-tabs mb-4" id="viewTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="btnFuncionarios" data-bs-toggle="tab" data-bs-target="#funcionarios-view" type="button" role="tab">
                            <i class="fas fa-users me-2"></i>Lista de Funcionários
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="btnHistorico" data-bs-toggle="tab" data-bs-target="#historico-view" type="button" role="tab">
                            <i class="fas fa-history me-2"></i>Histórico
                        </button>
                    </li>
                   
                </ul>

                <!-- Conteúdo das Abas -->
                <div class="tab-content" id="viewTabsContent">
                    <!-- Tab Funcionários -->
                    <div class="tab-pane fade show active" id="funcionarios-view" role="tabpanel">
                        <div class="card h-100 shadow-sm border-0 rounded-lg">
                            <div class="card-header bg-gradient-primary text-white border-0 d-flex justify-content-between align-items-center py-3">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-users me-2"></i>Lista de Funcionários
                                </h6>
                                
                                <div class="d-flex align-items-center">
                                    <div class="input-group input-group-sm me-2" style="width: 250px;">
                                        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Pesquisar funcionários...">
                                        <button class="btn btn-light" type="button" id="searchButton">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                    
                                    <button type="button" id="btnAbrirModal" class="btn btn-light btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAdicionarFuncionario">
                                        <i class="fas fa-user-plus me-1"></i> Adicionar Funcionário
                                    </button>
                                </div>
                            </div>
                            
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0" id="funcionariosTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Foto</th>
                                                <th>Nome</th>
                                                <th>Departamento</th>
                                                <th>Contato</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody id="funcionariosTableBody">
                                            <!-- Dados serão inseridos dinamicamente -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Histórico -->
                  <div class="tab-pane fade" id="historico-view" role="tabpanel">
    <div class="row g-4">
        <!-- Coluna de seleção de funcionário -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-header bg-gradient-primary text-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-user-circle me-2"></i>Selecionar Funcionário
                    </h6>
                </div>
                <div class="card-body">
                    <select class="form-select mb-3" id="selectFuncionarioHistorico">
                        <option value="">Selecione um funcionário</option>
                        <!-- Os funcionários serão inseridos aqui via JavaScript -->
                    </select>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" id="btnCarregarHistorico">
                            <i class="fas fa-search me-2"></i>Carregar Histórico
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coluna de exibição do histórico -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-header bg-gradient-primary text-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-history me-2"></i>Histórico do Funcionário
                    </h6>
                </div>
                <div class="card-body" id="historicoContent">
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-user-clock fa-3x mb-3"></i>
                        <p>Selecione um funcionário para ver seu histórico</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalDetalhes" tabindex="-1" aria-labelledby="modalDetalhesLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalDetalhesLabel"><i class="fas fa-info-circle me-2"></i>Detalhes da Venda</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body" id="modalDetalhesBody">
        <!-- Conteúdo preenchido dinamicamente -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

    <!-- Modal de Visualização (Detalhes) do Funcionário -->
   <div class="modal fade" id="modalDetalhesFuncionario" tabindex="-1" aria-labelledby="modalDetalhesFuncionarioLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetalhesFuncionarioLabel">Detalhes do Funcionário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <div id="conteudoModalDetalhesFuncionario">
                        <!-- Conteúdo dinâmico será inserido aqui -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal de Editar Funcionário -->
    <div class="modal fade" id="modalEditarFuncionario" tabindex="-1" aria-labelledby="modalFuncionarioLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalFuncionarioLabel">
                    <i class="fas fa-user-plus"></i>
                    Editar Funcionário
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="formEdicaoFuncionario">
                    <!-- Foto do Funcionário -->
                    <div class="text-center mb-4">
                        <div class="foto-container">
                           <img id="previewFoto" alt="Preview" 
     style="display: none; width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">

                            <label for="foto" class="foto-upload-btn">
                                <i class="fas fa-camera"></i>
                            </label>
                            <input type="file" id="foto" name="foto" class="d-none" accept="image/*">
                        </div>
                        <small class="text-muted d-block mt-2">Clique no ícone da câmera para adicionar uma foto</small>
                    </div>

                    <!-- Informações Pessoais -->
                    <div class="section-header">
                        <h6><i class="fas fa-user"></i>Informações Pessoais</h6>
                    </div>

                    <div class="form-group-card">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-user"></i>Nome Completo *
                                </label>
                                <input type="text" class="form-control" name="nome" required placeholder="Digite o nome completo">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-envelope"></i>Email *
                                </label>
                                <input type="email" class="form-control" name="email" required placeholder="exemplo@empresa.com">
                            </div>
                        </div>
                        <input type="hidden" name="id" id="idFuncionario">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-phone"></i>Telefone
                                </label>
                                <input type="tel" class="form-control" name="telefone" placeholder="(11) 99999-9999">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-calendar"></i>Data de Nascimento
                                </label>
                                <input type="date" class="form-control" name="data_nascimento">
                            </div>
                        </div>
                    </div>

                    <!-- Endereço -->
                    <div class="form-group-card">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt"></i>Endereço
                        </label>
                        <br>
                        <a href="#" class="toggle-endereco mt-2" onclick="toggleEnderecoDetalhado(event)">
                            <i class="fas fa-plus me-1" id="toggleIcon"></i>Adicionar endereço detalhado
                        </a>

                 <div id="enderecoDetalhado" class="endereco-expandido d-none">
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <label class="form-label">CEP</label>
            <input type="text" class="form-control" name="cep" id="cep" placeholder="00000-000" maxlength="9">
        </div>
        <div class="col-md-6">
            <label class="form-label">Rua/Avenida</label>
            <input type="text" class="form-control" name="rua" id="rua" placeholder="Nome da rua">
        </div>
        <div class="col-md-3">
            <label class="form-label">Número</label>
            <input type="text" class="form-control" name="numero" id="numero" placeholder="123">
        </div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label">Bairro</label>
            <input type="text" class="form-control" name="bairro" id="bairro" placeholder="Nome do bairro">
        </div>
        <div class="col-md-6">
            <label class="form-label">Ponto de Referência</label>
            <input type="text" class="form-control" name="referencia" id="referencia" placeholder="Próximo ao...">
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Cidade</label>
            <input type="text" class="form-control" name="cidade" id="cidade" placeholder="Nome da cidade">
        </div>
        <div class="col-md-6">
            <label class="form-label">UF</label>
            <input type="text" class="form-control" name="uf" id="uf" placeholder="Estado">
        </div>
    </div>
</div>

                    </div>

            <div class="section-header">
    <h6><i class="fas fa-briefcase"></i> Informações Profissionais</h6>
</div>

<div class="form-group-card">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-building"></i> Departamento *
            </label>
            <select class="form-select" name="departamento" required>
                <option value="">Selecione o departamento</option>
                <option value="vendas">🎯 Vendas</option>
                <option value="marketing">📢 Marketing</option>
                <option value="rh">👥 Recursos Humanos</option>
                <option value="financeiro">💰 Financeiro</option>
                <option value="administrativo">📋 Administrativo</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">
                <i class="fas fa-chart-line"></i> Status *
            </label>
            <select class="form-select" name="status" required>
                <option value="ativo">✅ Ativo</option>
                <option value="inativo">❌ Inativo</option>
                <option value="ferias">🏖️ Em Férias</option>
            </select>
        </div>
    </div>
    <div class="row g-3 mt-2">
        <div class="col-md-12">
            <label class="form-label">
                <i class="fas fa-calendar-day"></i> Data de admissão *
            </label>
            <input type="date" name="tempo_empresa" class="form-control">
        </div>
    </div>
</div>
                    <!-- Informações Adicionais -->
                    <div class="section-header">
                        <h6><i class="fas fa-info-circle"></i>Informações Adicionais</h6>
                    </div>

                    <div class="form-group-card">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-id-card"></i>CPF
                                </label>
                                <input type="text" class="form-control" name="cpf" placeholder="000.000.000-00" maxlength="14">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-file-alt"></i>RG
                                </label>
                                <input type="text" class="form-control" name="rg" placeholder="00.000.000-0">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>Cancelar
                </button>
                <button type="submit" form="formEdicaoFuncionario" class="btn btn-primary">
                    <i class="fas fa-save"></i>Salvar Funcionário
                </button>
            </div>
        </div>
    </div>
</div>

    <!-- Modal de Adicionar Funcionário -->
   <div class="modal fade" id="modalAdicionarFuncionario" tabindex="-1" aria-labelledby="modalAdicionarFuncionarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalClienteLabel">
                    <i class="fas fa-user-plus"></i> Adicionar Funcionário
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Progress Bar -->
                <div class="progress mb-4" style="height: 4px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 33%" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                
                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs nav-fill mb-4" id="funcionarioTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="dados-pessoais-tab" data-bs-toggle="tab" data-bs-target="#dados-pessoais" type="button" role="tab">
                            <i class="fas fa-user me-2"></i>Dados Pessoais
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="contato-tab" data-bs-toggle="tab" data-bs-target="#contato" type="button" role="tab">
                            <i class="fas fa-phone me-2"></i>Contato
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="acesso-tab" data-bs-toggle="tab" data-bs-target="#acesso" type="button" role="tab">
                            <i class="fas fa-key me-2"></i>Acesso
                        </button>
                    </li>
                </ul>

                <form id="formAdicionarFuncionario" enctype="multipart/form-data">
                    <div class="tab-content" id="funcionarioTabContent">
                        <!-- Dados Pessoais -->
                        <div class="tab-content" id="funcionarioTabContent">
    <!-- Dados Pessoais -->
    <div class="tab-pane fade show active" id="dados-pessoais" role="tabpanel">
    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-user text-success me-2"></i>Nome Completo *
                </label>
                <input type="text" name="nome" class="form-control form-control-lg" 
                       placeholder="Digite o nome completo do funcionário" required>
                <div class="invalid-feedback">
                    Por favor, informe o nome completo.
                </div>
            </div>
            
            <!-- Linha com RG, CPF e Data Nascimento -->
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-id-card text-success me-2"></i>RG
                        </label>
                        <input type="text" name="rg" class="form-control" 
                               placeholder="Digite o RG" data-mask="00.000.000-0">
                        <small class="text-muted">Formato: 00.000.000-0</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-id-card text-success me-2"></i>CPF *
                        </label>
                        <input type="text" name="cpf" class="form-control" 
                               placeholder="Digite o CPF" required data-mask="000.000.000-00">
                        <div class="invalid-feedback">
                            Por favor, informe um CPF válido.
                        </div>
                        <small class="text-muted">Formato: 000.000.000-00</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar-alt text-success me-2"></i>Data Nascimento *
                        </label>
                        <input type="date" name="data_nascimento" class="form-control" required>
                        <div class="invalid-feedback">
                            Por favor, informe a data de nascimento.
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <br>
            <!-- Nova linha com Departamento e Data de Admissão -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-building text-success me-2"></i>Departamento *
                        </label>
                        <select name="departamento" class="form-select" required>
                            <option value="">Selecione o departamento</option>
                            <option value="Administrativo">Administrativo</option>
                            <option value="Financeiro">Financeiro</option>
                            <option value="RH">Recursos Humanos</option>
                            <option value="Vendas">Vendas</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Outro">Outro</option>
                        </select>
                        <div class="invalid-feedback">
                            Por favor, selecione o departamento.
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar-check text-success me-2"></i>Data de Admissão *
                        </label>
                        <input type="date" name="data_admissao" class="form-control" required>
                        <div class="invalid-feedback">
                            Por favor, informe a data de admissão.
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-camera text-success me-2"></i>Foto do Perfil
                </label>
                <div class="upload-area text-center p-4 border-2 border-dashed rounded" 
                     style="border-color: #28a745; background-color: #f8f9fa;">
                    <div class="upload-preview mb-3">
                       <img id="previewFoto" alt="Preview"
     style="display: none; width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">

                        <div id="uploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                            <p class="text-muted">Clique para selecionar</p>
                        </div>
                    </div>
                    <input type="file" name="foto" id="fotoInput" class="form-control" 
                           accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-outline-success btn-sm" 
                            onclick="document.getElementById('fotoInput').click()">
                        <i class="fas fa-plus me-1"></i>Selecionar Foto
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
                        <!-- Contato -->
                      <div class="tab-pane fade" id="contato" role="tabpanel">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-envelope text-success me-2"></i>Email *
                </label>
                <input type="email" name="email" class="form-control form-control-lg" 
                       placeholder="exemplo@empresa.com" required>
                <div class="invalid-feedback">
                    Por favor, informe um email válido.
                </div>
                <small class="text-muted">Este email será usado para login no sistema.</small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-phone text-success me-2"></i>Telefone
                </label>
                <input type="text" name="telefone" class="form-control form-control-lg" 
                       placeholder="(11) 99999-9999" data-mask="(00) 00000-0000">
                <small class="text-muted">Formato: (xx) xxxxx-xxxx</small>
            </div>
        </div>
    </div>

    <!-- Endereço detalhado -->
   <div class="mb-4">
    <h6 class="fw-bold mb-3">
        <i class="fas fa-map-marker-alt text-success me-2"></i>Endereço
    </h6>
    
    <div class="row g-3">
        <div class="col-md-3">  
            <div class="mb-3">
                <label class="form-label fw-bold">CEP *</label>
                <input type="text" name="cep" class="form-control form-control-lg" 
                       placeholder="00000-000" data-mask="00000-000" >
                <small class="text-muted">Formato: 00000-000</small>
            </div>
        </div>
        
        <div class="col-md-5">  
            <div class="mb-3">
                <label class="form-label fw-bold">Rua *</label>
                <input type="text" name="rua" class="form-control form-control-lg" 
                       placeholder="Nome da rua/avenida" >
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="mb-3">
                <label class="form-label fw-bold">Número *</label>
                <input type="text" name="numero" class="form-control form-control-lg" 
                       placeholder="Nº" >
            </div>
        </div>

        <div class="col-md-5">  
            <div class="mb-3">
                <label class="form-label fw-bold">Bairro *</label>
                <input type="text" name="bairro" class="form-control form-control-lg" 
                       placeholder="Bairro" >
            </div>
        </div>
        
        <div class="col-md-5"> 
            <div class="mb-3">
                <label class="form-label fw-bold">Cidade *</label>
                <input type="text" name="cidade" class="form-control form-control-lg" 
                       placeholder="Cidade" >
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="mb-3">
                <label class="form-label fw-bold">UF *</label>
                       <select name="uf" class="form-select" >
                        <option value="">Selecione</option>
                        <option value="AC">AC</option>
                        <option value="AL">AL</option>
                        <option value="AP">AP</option>
                        <option value="AM">AM</option>
                        <option value="BA">BA</option>
                        <option value="CE">CE</option>
                        <option value="DF">DF</option>
                        <option value="ES">ES</option>
                        <option value="GO">GO</option>
                        <option value="MA">MA</option>
                        <option value="MT">MT</option>
                        <option value="MS">MS</option>
                        <option value="MG">MG</option>
                        <option value="PA">PA</option>
                        <option value="PB">PB</option>
                        <option value="PR">PR</option>
                        <option value="PE">PE</option>
                        <option value="PI">PI</option>
                        <option value="RJ">RJ</option>
                        <option value="RN">RN</option>
                        <option value="RS">RS</option>
                        <option value="RO">RO</option>
                        <option value="RR">RR</option>
                        <option value="SC">SC</option>
                        <option value="SP">SP</option>
                        <option value="SE">SE</option>
                        <option value="TO">TO</option>
                    </select>
            </div>
        </div>

        <div class="col-12">
            <div class="mb-3">
                <label class="form-label fw-bold">Ponto de Referência</label>
                <input type="text" name="referencia" class="form-control form-control-lg" 
                       placeholder="Ex: Próximo ao mercado X">
            </div>
        </div>
    </div>
</div>
  </div>
                        <!-- Acesso -->
                        <div class="tab-pane fade" id="acesso" role="tabpanel">
                            <div class="alert alert-info d-flex align-items-center mb-4">
                                <i class="fas fa-info-circle me-2"></i>
                                <div>
                                    <strong>Configuração de Acesso</strong><br>
                                    <small>Defina as credenciais de acesso ao sistema para este funcionário.</small>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-lock text-success me-2"></i>Senha *
                                        </label>
                                        <div class="input-group">
                                            <input type="password" name="senha" id="senhaInput" class="form-control form-control-lg" 
                                                   placeholder="Mínimo 6 caracteres" required>
                                            <button class="btn btn-outline-secondary" type="button" id="toggleSenha">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="password-strength mt-2">
                                            <div class="progress" style="height: 4px;">
                                                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                            </div>
                                            <small class="text-muted">Força da senha: <span id="senhaStrength">Muito fraca</span></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-check-circle text-success me-2"></i>Confirmar Senha *
                                        </label>
                                        <div class="input-group">
                                            <input type="password" name="confirmar_senha" id="confirmarSenhaInput" 
                                                   class="form-control form-control-lg" placeholder="Confirme a senha" required>
                                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmarSenha">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="password-match mt-2">
                                            <small id="senhaMatch" class="text-muted">As senhas devem ser iguais</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-shield-alt text-success me-2"></i>Dicas de Segurança
                                    </h6>
                                    <ul class="list-unstyled mb-0">
                                        <li><i class="fas fa-check text-success me-2"></i>Use pelo menos 6 caracteres</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Combine letras e números</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Inclua caracteres especiais</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Evite informações pessoais</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancelar
                </button>
                <div>
                    <button type="button" class="btn btn-outline-success me-2" id="btnAnterior" disabled>
                        <i class="fas fa-chevron-left me-2"></i>Anterior
                    </button>
                    <button type="button" class="btn btn-success" id="btnProximo">
                        Próximo <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                    <button type="submit" form="formAdicionarFuncionario" class="btn btn-success" id="btnSalvar" style="display: none;">
                        <i class="fas fa-save me-2"></i>Salvar Funcionário
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Scripts -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chart.js/3.9.1/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src= "js/scriptadmin.js"></script>
    <script src= "js/funcionarios/scriptfunc.js"></script>
    <script src= "js/funcionarios/listarfuncionarios.js"></script>
    <script src= "js/funcionarios/modaldetalhes.js"></script>
    <script src= "js/funcionarios/modaledicao.js"></script>
    <script src= "js/funcionarios/modalexclusao.js"></script>
    <script src= "js/funcionarios/adicionarFuncionario.js"></script>
    <script src= "js/funcionarios/historico.js"></script>
    
    </body>
    </html>
