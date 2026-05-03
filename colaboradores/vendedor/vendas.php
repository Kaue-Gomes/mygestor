
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor Colaborators</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/stylevenda.css">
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
                    <i class="fas fa-chart-line me-2"></i>
                    <h5 class="mb-0 d-none d-md-block">Clientes</h5>
                    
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
                       <a href="vendas"><i class="fas fa-car me-2"></i> <span>Veiculos</span></a>
                    </div>
                    <div class="sidebar-item ">
                        <a href="clientes"> <i class="fas fa-users"></i> <span>Clientes</span></a>
                    </div>
                <div class="sidebar-item">
                        <a href="notifications"><i class="fas fa-handshake me-2"></i> <span>Minhas vendas</span></a>
                    </div>
                  
                    <div class="sidebar-item">
                       <a href="config"><i class="fas fa-cog"></i> <span>Configurações</span></a>
                    </div>
                    
                    <hr>
                    
                    <div class="sidebar-item" id="logout-button">
                        <i class="fas fa-sign-out-alt"></i> <span>Sair</span>
                    </div>
                </div>
            </div>
        
   
           <!-- Main Content -->
<!-- Main Content -->
<div class="content" id="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="animated fadeIn">Veículos</h4>
        <div class="d-md-flex d-none align-items-center">
            <!-- Espaço para botões adicionais se necessário -->
        </div>
    </div>
    
    <!-- Card de Adicionar Veículo -->
   <div id="adicionarVeiculoSection" class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <!-- Header com gradient -->
                <div class="card-header gradient-bg text-white border-0 d-flex justify-content-between align-items-center py-4 rounded-top-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-car me-2"></i>Adicionar Veículo
                    </h5>
                    <div class="badge bg-light text-dark rounded-pill px-3 py-2">
                        <i class="fas fa-clock me-1"></i>
                        <span id="tempoFormulario">00:00</span>
                    </div>
                </div>

                <!-- Indicador de Progresso -->
                <div class="card-body pt-4 pb-2">
                    <div class="step-indicator">
                        <div class="step active" data-step="1">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="step" data-step="2">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div class="step" data-step="3">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="step" data-step="4">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                </div>

                <div class="card-body px-5 pb-5">
                    <form id="formAdicionarVeiculo" enctype="multipart/form-data" method="POST">
                        
                        <!-- Seção 1: Informações Básicas -->
                        <div class="form-section active" data-section="1">
                            <h6 class="text-primary mb-4">
                                <i class="fas fa-info-circle me-2"></i>Informações Básicas
                            </h6>
                            
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="modelo" name="modelo" required placeholder="Modelo">
                                        <label for="modelo">
                                            <i class="fas fa-tag me-1"></i>Modelo
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="marca" name="marca" required placeholder="Marca">
                                        <label for="marca">
                                            <i class="fas fa-industry me-1"></i>Marca
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select class="form-select" id="tipo" name="tipo" required>
                                            <option value="">Selecione</option>
                                            <option value="moto">Moto</option>
                                            <option value="carro">Carro</option>
                                        </select>
                                        <label for="tipo">
                                            <i class="fas fa-car-side me-1"></i>Tipo
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mt-3">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="ano" name="ano" required placeholder="Ano (ex: 2020 ou 2020/2021)">
                                        <label for="ano">
                                            <i class="fas fa-calendar-alt me-1"></i>Ano
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="cor" name="cor" placeholder="Cor">
                                        <label for="cor">
                                            <i class="fas fa-palette me-1"></i>Cor
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="placa" name="placa" placeholder="Placa">
                                        <label for="placa">
                                            <i class="fas fa-car me-1"></i>Placa
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Seção 2: Especificações Técnicas -->
                        <div class="form-section" data-section="2">
                            <h6 class="text-primary mb-4">
                                <i class="fas fa-cogs me-2"></i>Especificações Técnicas
                            </h6>
                            
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select class="form-select" id="combustivel" name="combustivel" required>
                                            <option value="">Selecione</option>
                                            <option value="FLEX">Flex</option>
                                            <option value="GASOLINA">Gasolina</option>
                                            <option value="HIBRIDO">Híbrido</option>
                                            <option value="ALCOOL">Álcool</option>
                                            <option value="ELETRICO">Elétrico</option>
                                            <option value="ETANOL">Etanol</option>
                                           
                                        </select>
                                        <label for="combustivel">
                                            <i class="fas fa-gas-pump me-1"></i>Combustível
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="categoria" name="categoria" placeholder="Ex: SUV, TRAIL">
                                        <label for="categoria">
                                            <i class="fas fa-clipboard-list me-1"></i>Categoria
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="km" name="km" placeholder="Quilometragem" min="0">
                                        <label for="km">
                                            <i class="fas fa-tachometer-alt me-1"></i>Quilometragem (KM)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Seção 3: Valores Financeiros -->
                        <div class="form-section" data-section="3">
                            <h6 class="text-primary mb-4">
                                <i class="fas fa-dollar-sign me-2"></i>Valores Financeiros
                            </h6>
                            
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control money-input" id="valor_compra" name="valor_compra" placeholder="Valor de Compra">
                                        <label for="valor_compra">
                                            <i class="fas fa-shopping-cart me-1"></i>Valor de Compra (R$)
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control money-input" id="valor_venda" name="valor_venda" placeholder="Valor de Venda">
                                        <label for="valor_venda">
                                            <i class="fas fa-hand-holding-usd me-1"></i>Valor de Venda (R$)
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="">Selecione</option>
                                            <option value="VENDIDO">Vendido</option>
                                            <option value="NAO VENDIDO">Não Vendido</option>
                                            
                                        </select>
                                        <label for="status">
                                            <i class="fas fa-flag me-1"></i>Status
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Cálculo de Lucro -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="alert alert-info d-flex align-items-center" id="calculoLucro" style="display: none !important;">
                                        <i class="fas fa-calculator me-2"></i>
                                        <div>
                                            <strong>Lucro Estimado: </strong>
                                            <span class="valor-display" id="lucroDisplay">R$ 0,00</span>
                                            <small class="d-block text-muted mt-1">
                                                Margem: <span id="margemDisplay">0%</span>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Seção 4: Mídia e Observações -->
                        <div class="form-section" data-section="4">
                            <h6 class="text-primary mb-4">
                                <i class="fas fa-camera me-2"></i>Mídia e Observações
                            </h6>
                            
                            <div class="row g-4">
                                <div class="col-md-8">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="comentario" name="comentario" rows="4" placeholder="Comentário" style="height: 120px;"></textarea>
                                        <label for="comentario">
                                            <i class="fas fa-comment-alt me-1"></i>Comentário
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="foto" class="form-label fw-semibold">
                                        <i class="fas fa-camera me-1"></i>Foto do Veículo
                                    </label>
                                    <div class="input-group mb-3">
                                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                        <label class="input-group-text" for="foto">
                                            <i class="fas fa-upload"></i>
                                        </label>
                                    </div>
                                    <div id="previewContainer" class="mt-3" style="display: none;">
                                        <img id="previewImage" class="preview-image" alt="Preview">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Navegação -->
                        <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top">
                            <button type="button" class="btn btn-outline-secondary btn-lg px-4 rounded-3" id="btnAnterior" style="display: none;">
                                <i class="fas fa-chevron-left me-1"></i>Anterior
                            </button>
                            
                            <div class="ms-auto">
                                <button type="button" class="btn btn-primary btn-lg px-4 rounded-3" id="btnProximo">
                                    Próximo <i class="fas fa-chevron-right ms-1"></i>
                                </button>
                                <button type="submit" class="btn btn-success btn-lg px-4 shadow-sm rounded-3" id="btnSalvar" style="display: none;">
                                    <i class="fas fa-save me-1"></i>Salvar Veículo
                                </button>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="progress mt-3" style="height: 6px;">
                            <div class="progress-bar bg-gradient" id="progressBar" role="progressbar" style="width: 25%"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>




           <!-- Card de Veículos em Estoque (estrutura reformulada) -->
           <div class="col-12 mt-4">
    <div class="card h-100 shadow-sm border-0 rounded-lg bg-body">
        <div class="card-header bg-gradient-primary text-white border-0 d-flex justify-content-between align-items-center py-3">
            <h6 class="mb-0 fw-bold">
                <i class="fas fa-car me-2"></i>Veículos em Estoque
            </h6>
            <a href="#" id="btnMostrarFormulario" class="btn btn-sm btn-light">
                <i class="fas fa-plus me-1"></i>Adicionar Veículo
            </a>
        </div>

        <div class="card-body p-4 d-flex flex-column h-100">
            <div class="row mb-4 g-3 flex-grow-1">
                
                <!-- Total em Estoque -->
                <div class="col-xl-4 col-md-6 d-flex">
                    <div class="p-3 w-100 rounded shadow-sm bg-body">
                        <div class="d-flex justify-content-between align-items-center h-100">
                            <div>
                                <h6 class="text-muted mb-1">Total em Estoque</h6>
                                <h4 id="totalEstoque" class="mb-0 fw-bold">0</h4>
                            </div>
                            <div class="bg-primary-subtle rounded-circle p-3">
                                <i class="fas fa-car fa-lg text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carros -->
                <div class="col-xl-4 col-md-6 d-flex">
                    <div class="p-3 w-100 rounded shadow-sm bg-body">
                        <div class="d-flex justify-content-between align-items-center h-100">
                            <div>
                                <h6 class="text-muted mb-1">Carros</h6>
                                <h4 id="totalCarros" class="mb-0 fw-bold">0</h4>
                            </div>
                            <div class="bg-success-subtle rounded-circle p-3">
                                <i class="fas fa-car-side fa-lg text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Motos -->
                <div class="col-xl-4 col-md-6 d-flex">
                    <div class="p-3 w-100 rounded shadow-sm bg-body">
                        <div class="d-flex justify-content-between align-items-center h-100">
                            <div>
                                <h6 class="text-muted mb-1">Motos</h6>
                                <h4 id="totalMotos" class="mb-0 fw-bold">0</h4>
                            </div>
                            <div class="bg-info-subtle rounded-circle p-3">
                                <i class="fas fa-motorcycle fa-lg text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

            <!-- Filtros -->
            <div class="filter-bar mb-4 p-3 bg-body rounded shadow-sm">
    <div class="row g-3 align-items-center">
        <div class="col-lg-4 col-md-6">
            <div class="position-relative">
                <i class="fas fa-search search-icon"></i>
                <input 
                    type="text" 
                    id="filtroModelo" 
                    class="form-control search-input ps-4 py-2 border-0 shadow-sm" 
                    placeholder="Buscar veículo...">
            </div>
        </div>
        <div class="col-lg-8 col-md-6">
            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                <select id="filtroTipo" class="form-select border-0 shadow-sm" style="max-width: 150px;">
                    <option value="">Tipo</option>
                    <option value="carro">Carro</option>
                    <option value="moto">Moto</option>
                </select>
                <select id="filtroMarca" class="form-select border-0 shadow-sm" style="max-width: 150px;">
                    <option value="">Marca</option>
                </select>
                <select id="filtroAno" class="form-select border-0 shadow-sm" style="max-width: 150px;">
                    <option value="">Ano</option>
                </select>
            </div>
        </div>
    </div>
</div>

            <!-- Abas -->
            <ul class="nav nav-tabs mb-4" id="viewTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="btnGrid" data-bs-toggle="tab" data-bs-target="#grid-view" type="button" role="tab">
                        <i class="fas fa-th me-2"></i>Grid
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="btnTable" data-bs-toggle="tab" data-bs-target="#list-view" type="button" role="tab">
                        <i class="fas fa-list me-2"></i>Lista
                    </button>
                </li>
            </ul>

            <!-- Conteúdo das Abas -->
            <div class="tab-content" id="viewTabsContent">

               <!-- Visualização Grid -->
<div class="tab-pane fade show active" id="grid-view" role="tabpanel" aria-labelledby="btnGrid">
    <div class="row g-4" id="grid-container">
        <!-- Conteúdo será carregado via JavaScript -->
        <?php if (!empty($veiculos)) : ?>
            <?php foreach ($veiculos as $veiculo) : ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0 rounded-lg overflow-hidden position-relative">
                        <?php if (!empty($veiculo['badge'])) : ?>
                            <span class="badge bg-<?php echo $veiculo['badge_color']; ?> position-absolute m-2">
                                <?php echo $veiculo['badge']; ?>
                            </span>
                        <?php endif; ?>
                        <img src="<?php echo !empty($veiculo['imagem']) ? '../' . $veiculo['imagem'] : '/api/placeholder/400/200'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($veiculo['modelo']); ?>" style="height: 160px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-1"><?php echo htmlspecialchars($veiculo['modelo']); ?></h5>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small"><?php echo htmlspecialchars($veiculo['tipo']); ?> • <?php echo htmlspecialchars($veiculo['ano']); ?></span>
                                <span class="fw-bold text-primary">R$ <?php echo number_format($veiculo['preco'], 2, ',', '.'); ?></span>
                            </div>
                            <div class="vehicle-specs d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-light text-dark"><i class="fas fa-tachometer-alt me-1"></i><?php echo htmlspecialchars($veiculo['km']); ?> km</span>
                                <span class="badge bg-light text-dark"><i class="fas fa-palette me-1"></i><?php echo htmlspecialchars($veiculo['cor']); ?></span>
                                <span class="badge bg-light text-dark"><i class="fas fa-gas-pump me-1"></i><?php echo htmlspecialchars($veiculo['combustivel']); ?></span>
                            </div>
                            <div class="d-grid gap-2">
                              
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="col-12 text-center">
                <p class="text-muted"><?php echo $mensagem_vazia ?? 'Nenhum veículo encontrado'; ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Visualização Lista -->
<div class="tab-pane fade" id="list-view" role="tabpanel" aria-labelledby="btnTable">
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Imagem</th>
                    <th>Modelo</th>
                    <th>Tipo</th>
                    <th>Ano</th>
                    <th>Preço</th>
                    <th>KM</th>
                    <th>Cor</th>
                    <th>Placa</th>
                    <th>Combustível</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <?php if (!empty($veiculos)) : ?>
                    <?php foreach ($veiculos as $veiculo) : ?>
                        <tr>
                            <td style="width: 120px;">
                                <img src="<?php echo !empty($veiculo['imagem']) ? '../' . $veiculo['imagem'] : '/api/placeholder/100/60'; ?>" 
                                     alt="<?php echo htmlspecialchars($veiculo['modelo']); ?>" 
                                     class="img-fluid rounded" style="max-height: 60px;">
                            </td>
                            <td><?php echo htmlspecialchars($veiculo['modelo']); ?></td>
                            <td><?php echo htmlspecialchars($veiculo['tipo']); ?></td>
                            <td><?php echo htmlspecialchars($veiculo['ano']); ?></td>
                            <td>R$ <?php echo number_format($veiculo['preco'], 2, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($veiculo['km']); ?> km</td>
                            <td><?php echo htmlspecialchars($veiculo['cor']); ?></td>
                             <td>
                                <?php echo htmlspecialchars($veiculo['placa']); ?></td>
                            </td>
                            <td><?php echo htmlspecialchars($veiculo['combustivel']); ?></td>
                           
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="9" class="text-center">Nenhum veículo encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<script>
    function confirmarExclusao(id) {
        Swal.fire({
            title: 'Tem certeza?',
            text: "Essa ação não poderá ser desfeita!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir!',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'excluir.php?id=' + id;
            }
        });
    }
</script>

                                                   
</div>   
</div> 
</div> 
        <!-- Modal de Edição -->
<!-- Modal de Edição -->
<div class="modal fade" id="modalEdicao" tabindex="-1" aria-labelledby="editarModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editarModalLabel"><i class="fas fa-edit me-2"></i>Editar Veículo</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
<div class="modal-body p-4">
  <form id="formEditarVeiculo" enctype="multipart/form-data">
    <input type="hidden" id="editId" name="id">
    <div class="row g-3">
      <!-- Linha 1: Modelo e Marca -->
      <div class="col-md-6">
        <label for="editModelo" class="form-label">Modelo</label>
        <input type="text" class="form-control" id="editModelo" name="modelo" required>
      </div>
      <div class="col-md-6">
        <label for="editMarca" class="form-label">Marca</label>
        <input type="text" class="form-control" id="editMarca" name="marca" required>
      </div>

      <!-- Linha 2: Ano, Valor Compra e Valor Venda -->
      <div class="col-md-4">
        <label for="editAno" class="form-label">Ano</label>
        <input type="text" class="form-control" id="editAno" name="ano" required placeholder="Ano (ex: 2020 ou 2020/2021)">
      </div>
      <div class="col-md-4">
        <label for="editValor" class="form-label">Valor de Compra</label>
        <input type="text" class="form-control money-input" id="editValor" name="valor_compra" required>
      </div>
      <div class="col-md-4">
        <label for="editValorVenda" class="form-label">Valor de Venda</label>
        <input type="text" class="form-control money-input" id="editValorVenda" name="valor_venda">
      </div>

      <!-- Linha 3: KM, Cor e Combustível -->
      <div class="col-md-4">
        <label for="editKm" class="form-label">KM</label>
        <input type="number" class="form-control" id="editKm" name="km">
      </div>
      <div class="col-md-4">
        <label for="editCor" class="form-label">Cor</label>
        <input type="text" class="form-control" id="editCor" name="cor">
      </div>
      <div class="col-md-4">
        <label for="editCombustivel" class="form-label">Combustível</label>
        <select class="form-select" id="editCombustivel" name="combustivel">
          <option value="" disabled selected>Selecione o combustível</option>
          <option value="Flex">Flex</option>
          <option value="Gasolina">Gasolina</option>
          <option value="Hibrido">Híbrido</option>
          <option value="Alcool">Álcool</option>
          <option value="Eletrico">Elétrico</option>
          <option value="Etanol">Etanol</option>
        </select>
      </div>

      <!-- Linha 4: Tipo, Status e Placa -->
      <div class="col-md-4">
        <label for="editTipo" class="form-label">Tipo</label>
        <select class="form-select" id="editTipo" name="tipo">
          <option value="" disabled selected>Selecione o tipo</option>
          <option value="Carro">Carro</option>
          <option value="Moto">Moto</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="editStatus" class="form-label">Status</label>
        <select class="form-select" id="editStatus" name="status">
          <option value="VENDIDO">Vendido</option>
          <option value="NAO VENDIDO">Não Vendido</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="editPlaca" class="form-label">Placa</label>
        <input type="text" class="form-control" id="editPlaca" name="placa">
      </div>

      <!-- Linha 5: Upload de Imagem -->
      <div class="col-md-6">
        <label for="editImagem" class="form-label">Imagem do Veículo</label>
       <input type="file" class="form-control" id="editImagem" name="foto" accept="image/*">

      </div>
      

      <!-- Linha 6: Pré-visualização da Imagem -->
      <div class="col-12">
        <div class="image-preview-container">
          <img id="editPreviewFoto" src="" alt="Prévia da imagem" class="img-fluid mt-2" style="display:none; max-height:200px;">
        </div>
      </div>

      <!-- Linha 7: Observações -->
      <div class="col-12">
        <label for="editObservacoes" class="form-label">Observações</label>
        <textarea class="form-control" id="editObservacoes" name="observacoes" rows="3"></textarea>
      </div>
    </div>

    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" id data-bs-dismiss="modal">Cancelar</button>
      <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    </div>
  </form>
</div>

    </div>
  </div>
</div>

<div id="alertContainer" style="position:fixed; top:20px; right:20px; z-index:9999;"></div>



        <script src="../../js/auth.js"></script>
        <script src="https://unpkg.com/imask"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
        <script src="js/script.js"></script>
        <script src="js/scriptCars.js"></script>
        <script src="js/CarregarVeiculos.js"></script>
         <script src="js/idClient.js"></script>
       <script >
       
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
