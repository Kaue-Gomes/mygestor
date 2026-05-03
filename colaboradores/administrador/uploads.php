<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor - Uploads</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/uploads.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../../assets/img/android-chrome-192x192.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.3.0/papaparse.min.js"></script>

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
                    <h5 class="mb-0 d-none d-md-block">Uploads</h5>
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
                    <div class="sidebar-item ">
                        <a href="veiculos"><i class="fas fa-car me-2"></i> <span>Veículos</span></a>
                    </div>
                    <div class="sidebar-item active">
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
                    <h4 class="animated fadeIn">Upload em Massa de Veículos</h4>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-primary" id="btnDownloadTemplate">
                            <i class="fas fa-download me-2"></i>Baixar Modelo
                        </button>
                        <button type="button" class="btn btn-success" id="btnProcessFile" disabled>
                            <i class="fas fa-cogs me-2"></i>Processar Arquivo
                        </button>
                    </div>
                </div>
                
                <!-- Instruções -->
                <div class="instruction-card">
                    <h5 class="mb-3">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Instruções para Upload
                    </h5>
                    <div class="row">
                        <div class="col-md-8">
                            <p class="mb-3">Para importar veículos em massa, seu arquivo deve conter as seguintes colunas:</p>
                            <div class="mb-3">
                                <strong>Campos Obrigatórios:</strong><br>
                                <span class="field-tag required-field">marca</span>
                                <span class="field-tag required-field">modelo</span>
                                <span class="field-tag required-field">ano</span>
                                <span class="field-tag required-field">valor_venda</span>
                                  <span class="field-tag required-field">valor_compra</span>
                                <span class="field-tag required-field">cor</span>
                                <span class="field-tag required-field ">combustivel</span>
                                <span class="field-tag required-field">km</span>
                                <span class="field-tag required-field ">placa</span>
                                <span class="field-tag required-field">status</span>
                                <span class="field-tag required-field">categoria</span>
                                <span class="field-tag required-field">tipo</span>
                            </div>
                            <div class="mb-3">
                                <strong>Campos Opcionais:</strong><br>
                                <span class="field-tag">comentario</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-info">
                                <i class="fas fa-lightbulb me-2"></i>
                                <strong>Dica:</strong> Baixe o modelo para garantir que seu arquivo esteja no formato correto.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Área de Upload -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm border-0 rounded-lg">
                            <div class="card-header bg-gradient-primary text-white">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>Área de Upload
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="upload-zone" id="uploadZone">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <h5 class="mb-2">Arraste e solte seu arquivo aqui</h5>
                                    <p class="text-muted mb-3">ou</p>
                                    <input type="file" id="fileInput" class="d-none" accept=".xlsx,.xls,.csv">
                                    <button type="button" class="btn btn-primary" onclick="document.getElementById('fileInput').click()">
                                        <i class="fas fa-folder-open me-2"></i>Escolher Arquivo
                                    </button>
                                    <p class="text-muted mt-3 small">
                                        Formatos aceitos: .xlsx, .xls, .csv (máximo 10MB)
                                    </p>
                                </div>

                                <div id="fileInfo" class="file-info" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">
                                                <i class="fas fa-file-excel me-2 text-success"></i>
                                                <span id="fileName"></span>
                                            </h6>
                                            <small class="text-muted">
                                                Tamanho: <span id="fileSize"></span> | 
                                                Tipo: <span id="fileType"></span>
                                            </small>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-danger" id="removeFile">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="progress-container">
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: 0%">0%</div>
                                    </div>
                                    <small class="text-muted mt-2">Processando arquivo...</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Prévia dos Dados -->
                <div id="previewSection" class="row mt-4" style="display: none;">
                    <div class="col-12">
                        <div class="card shadow-sm border-0 rounded-lg">
                            <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold">
                                    <i class="fas fa-eye me-2"></i>Prévia dos Dados
                                </h6>
                                <div class="d-flex align-items-center">
                                    <div class="form-check form-switch me-3">
                                        <input class="form-check-input" type="checkbox" id="showErrors">
                                        <label class="form-check-label" for="showErrors">
                                            Mostrar apenas erros
                                        </label>
                                    </div>
                                    <span class="badge bg-light text-dark">
                                        <span id="previewCount">0</span> registros
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="preview-table">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="table-light sticky-top">
                                            <tr id="previewTableHeader">
                                                <!-- Cabeçalhos serão adicionados dinamicamente -->
                                            </tr>
                                        </thead>
                                        <tbody id="previewTableBody">
                                            <!-- Dados serão adicionados dinamicamente -->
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="js/scriptadmin.js"></script>
   <script src="js/uploads/uploads.js"></script>
</body>
</html>
