<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor Colaborators</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../../assets/img/android-chrome-192x192.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <style>
        .list-group-item {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .list-group-item:hover {
            background-color: #f8f9fa;
            transform: translateY(-1px);
        }
        
        .list-group-item img {
            border-radius: 4px;
        }
        
        #resultadosClientes, #resultadosVeiculos {
            position: absolute;
            z-index: 1050;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        #previewVeiculo {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        
        .input-group {
            position: relative;
        }
    </style>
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
                    <h5 class="mb-0 d-none d-md-block">Métricas</h5>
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
        <div class="sidebar-item active">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="animated fadeIn">Análise de vendas</h4>
                    <div class="d-md-flex d-none align-items-center">
                        <select class="form-select me-2" style="width: auto;">
                            <option>Este Mês</option>
                            <option>Últimos 3 Meses</option>
                            <option>Este Ano</option>
                        </select>
                    </div>
                </div>

                <!-- Métricas Principais -->
                <div class="row mb-4 g-4">
    <!-- Cartão de Vendas -->
    <div class="col-xl-4 col-md-6">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Vendas</h6>
                    <h3 class="mb-0 fw-bold text-primary" id="total-vendas">0</h3>
                    <small class="text-success">
                        <i class="fas fa-arrow-up me-1"></i>
                        <span id="percentual-vendas">0%</span> vs período anterior
                    </small>
                </div>
                <div class="stats-icon" style="background: rgba(37, 99, 235, 0.1);">
                    <i class="fas fa-car fa-lg text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Cartão de Receita -->
    <div class="col-xl-4 col-md-6">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Receita Gerada</h6>
                    <h3 class="mb-0 fw-bold text-success" id="receita-gerada">R$ 0</h3>
                    <small class="text-success">
                        <i class="fas fa-arrow-up me-1"></i>
                        <span id="percentual-receita">0%</span> vs período anterior
                    </small>
                </div>
                <div class="stats-icon" style="background: rgba(5, 150, 105, 0.1);">
                    <i class="fas fa-dollar-sign fa-lg text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Cartão de Meta -->
    <div class="col-xl-4 col-md-6">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Meta do Período</h6>
                    <h3 class="mb-0 fw-bold text-info" id="meta-percentage">0%</h3>
                    <small class="text-muted">
                        <span id="meta-detalhe">0 de 0 vendas</span>
                    </small>
                </div>
                <div class="stats-icon" style="background: rgba(6, 182, 212, 0.1);">
                    <i class="fas fa-target fa-lg text-info"></i>
                </div>
            </div>
        </div>
    </div>
</div>


                <!-- Abas -->
                <ul class="nav nav-tabs mb-4" id="viewTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="btnVendas" data-bs-toggle="tab" data-bs-target="#vendas-view" type="button" role="tab">
                            <i class="fas fa-handshake me-2"></i>Últimas Vendas
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="btnGraficos" data-bs-toggle="tab" data-bs-target="#graficos-view" type="button" role="tab">
                            <i class="fas fa-chart-bar me-2"></i>Análises
                        </button>
                    </li>
                    
                </ul>

                <!-- Conteúdo das Abas -->
               <div class="tab-content" id="viewTabsContent">
    <!-- Tab Vendas -->
<div class="tab-pane fade show active" id="vendas-view" role="tabpanel">
    <div class="card h-100 shadow-sm border-0 rounded-lg">
        <div class="card-header bg-gradient-primary text-white border-0 d-flex justify-content-between align-items-center py-3">
            <h6 class="mb-0 fw-bold">
                <i class="fas fa-handshake me-2"></i>Últimas Vendas Realizadas
            </h6>
            
            <div class="d-flex align-items-center">
                <!-- Search Field -->
                <div class="input-group input-group-sm me-2" style="width: 250px;">
                    <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Pesquisar vendas...">
                    <button class="btn btn-light" type="button" id="searchButton">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <!-- Add Sale Button -->
                <button type="button" id="btnAbrirModal" class="btn btn-light btn-sm fw-bold">
                    <i class="fas fa-user-plus me-1"></i> Adicionar Venda
                </button>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="salesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Data</th>
                            <th>Cliente</th>
                            <th>Veículo</th>
                            <th>Valor</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($vendas)) : ?>
                            <?php foreach ($vendas as $venda) : ?>
                                <tr class="sale-row" data-search="<?= strtolower(
                                    $venda['cliente_nome'] . ' ' .
                                    $venda['veiculo_modelo'] . ' ' .
                                    $venda['status'] . ' ' .
                                    date('d/m/Y', strtotime($venda['data_venda']))
                                ) ?>">
                                    <td><?= date('d/m/Y', strtotime($venda['data_venda'])) ?></td>
                                    <td>
                                        <div>
                                            <strong><?= htmlspecialchars($venda['cliente_nome']) ?></strong><br>
                                            <small class="text-muted"><?= htmlspecialchars($venda['cliente_email']) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?= htmlspecialchars($venda['veiculo_modelo']) ?></strong><br>
                                            <small class="text-muted">
                                                <?= htmlspecialchars($venda['categoria'] ?? '') ?> • 
                                                <?= htmlspecialchars($venda['combustivel'] ?? '') ?>
                                            </small>
                                        </div>
                                    </td>
                                    <td><strong>R$ <?= number_format($venda['valor'], 2, ',', '.') ?></strong></td>
                                    <td>
                                        <?php if ($venda['status'] == 'concluido') : ?>
                                            <span class="status-badge status-concluida">Concluída</span>
                                        <?php elseif ($venda['status'] == 'em andamento') : ?>
                                            <span class="status-badge status-andamento">Em Andamento</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary btn-ver-detalhes">
                                            <i class="fas fa-eye"></i> 
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Linha para "Nenhuma venda encontrada" -->
                        <tr id="noResultsRow" style="display: none;">
                            <td colspan="6" class="text-center text-muted py-4">
                                Nenhuma venda encontrada.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


                    <!-- Tab Gráficos -->
<div class="tab-pane fade" id="graficos-view" role="tabpanel">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-header bg-gradient-primary text-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-chart-line me-2"></i>Vendas por Mês
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="vendasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-header bg-gradient-primary text-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-chart-pie me-2"></i>Vendas por Tipo
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="tipoChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-header bg-gradient-primary text-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-trophy me-2"></i>Ranking de Performance
                    </h6>
                </div>
                <div class="card-body" id="rankingVendedores">
                    <!-- Itens do ranking serão inseridos aqui dinamicamente via JS -->
                </div>
            </div>
        </div>
<div class="col-lg-6">
    <div class="card shadow-sm border-0 rounded-lg">
        <div class="card-header bg-gradient-primary text-white border-0 py-3">
            <h6 class="mb-0 fw-bold">
                <i class="fas fa-calendar-check me-2"></i>Progresso da Meta
            </h6>
        </div>
        <div class="card-body" id="progressoMeta">
            <!-- Conteúdo será carregado dinamicamente via JavaScript -->
        </div>
    </div>
</div>

                </div>
            </div>
        </div>
    </div>
    
    <!-- 🚗 Modal de Adicionar Venda -->
<div class="modal fade" id="modalVenda" tabindex="-1" aria-labelledby="modalVendaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalVendaLabel">Adicionar Nova Venda</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <form id="formVenda">
                    <!-- Informações Básicas -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">👤 Cliente:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="pesquisaCliente" placeholder="Digite o nome do cliente...">
                                <button class="btn btn-outline-secondary" type="button" id="btnPesquisarCliente">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <select class="form-select mt-2" name="cliente" id="cliente" required>
                                <option value="">Selecione um cliente</option>
                            </select>
                            <div id="resultadosClientes" class="list-group mt-2" style="display: none; max-height: 200px; overflow-y: auto;"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">👨‍💼 Vendedor:</label>
                            <select class="form-select" name="vendedor" id="vendedor" required>
                                <option value="">Selecione um vendedor</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">🚗 Veículo:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="pesquisaVeiculo" placeholder="Digite marca, modelo ou placa...">
                            <button class="btn btn-outline-secondary" type="button" id="btnPesquisarVeiculo">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        <select class="form-select mt-2" name="veiculo" id="veiculo" required>
                            <option value="">Selecione um veículo</option>
                        </select>
                        <div id="resultadosVeiculos" class="list-group mt-2" style="display: none; max-height: 200px; overflow-y: auto;"></div>
                        
                        <!-- Preview do veículo selecionado -->
                        <div id="previewVeiculo" class="mt-3 p-3 border rounded" style="display: none;">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <img id="fotoVeiculo" src="" alt="Foto do veículo" class="img-fluid rounded" style="max-height: 80px;">
                                </div>
                                <div class="col-md-9">
                                    <h6 id="infoVeiculo" class="mb-1"></h6>
                                    <small id="detalhesVeiculo" class="text-muted"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informações da Venda -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">📅 Data da Venda:</label>
                            <input type="date" class="form-control" name="data_venda" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">💰 Valor da Venda:</label>
                            <input type="number" class="form-control" name="valor" step="0.01" required placeholder="R$ 0,00">
                        </div>
                    </div>

                    <!-- Tipo de Pagamento -->
                    <div class="mb-3">
                        <label class="form-label">💳 Tipo de Pagamento:</label>
                        <select class="form-select" name="tipo_pagamento" id="tipo_pagamento" required>
                            <option value="">Selecione o tipo de pagamento</option>
                            <option value="dinheiro">💰 Dinheiro</option>
                        <option value="pix">🧾 Pix</option>
                        <option value="Cartão">💳 Cartão</option>
                        <option value="Financiamento">🏛️ Financiamento</option>
                        </select>
                    </div>

                    <!-- Informações do Cartão -->
                    <div id="cartaoCampos" class="p-3 mb-3 rounded border" style="display: none;">
                        <div class="fw-bold mb-3">💳 Informações do Cartão</div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">💰 Valor Total:</label>
                                <input type="number" class="form-control" name="valor_total_cartao" id="valor_total_cartao" step="0.01" placeholder="R$ 0,00">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">💵 Valor das Parcelas:</label>
                                <input type="number" class="form-control" name="valor_parcelas_cartao" id="valor_parcelas_cartao" step="0.01" placeholder="R$ 0,00">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">🔢 Quantidade de Parcelas:</label>
                            <input type="number" class="form-control" name="quantidade_vezes_cartao" id="quantidade_vezes_cartao" min="1" placeholder="Ex: 12">
                        </div>
                    </div>

                    <!-- Informações do Financiamento -->
                    <div id="financiamentoCampos" class="p-3 mb-3 rounded border" style="display: none;">
                        <div class="fw-bold mb-3">🏦 Informações do Financiamento</div>
                        <div class="mb-3">
                            <label class="form-label">🏦 Banco:</label>
                            <input type="text" class="form-control" name="banco" id="banco" placeholder="Nome do banco">
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">💰 Valor Total:</label>
                                <input type="number" class="form-control" name="valor_total" id="valor_total" step="0.01" placeholder="R$ 0,00">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">💵 Valor das Parcelas:</label>
                                <input type="number" class="form-control" name="valor_parcelas" id="valor_parcelas" step="0.01" placeholder="R$ 0,00">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">🔢 Quantidade de Parcelas:</label>
                            <input type="number" class="form-control" name="quantidade_vezes" id="quantidade_vezes" min="1" placeholder="Ex: 48">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">📊 Status:</label>
                        <select class="form-select" name="status" required>
                            <option value="em andamento">⏳ Pendente</option>
                            <option value="concluido">✅ Concluída</option>
                        </select>
                    </div>

                    <!-- Botões -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">💾 Salvar Venda</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




    
<!-- Modal Estrutura -->
<div class="modal fade" id="modalDetalhes" tabindex="-1" aria-labelledby="modalDetalhesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetalhesLabel">Detalhes da Venda</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div id="conteudoModal">
          <!-- Conteúdo dinâmico será inserido aqui -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chart.js/3.9.1/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="js/scriptadmin.js"></script>
    <script src="js/dashboard/modal.js"></script>
    <script src="js/dashboard/grafico.js"></script>
    <script src="js/dashboard/modal_venda.js"></script>
    <script src="js/dashboard/dashboard.js"></script>



</body>
</html>
