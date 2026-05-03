<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor Colaborators</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/config.css">
    <link rel="icon" type="image/x-icon" href="../../assets/img/android-chrome-192x192.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">

</head>
<body>
    <    <div class="container-fluid">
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
        <div class="sidebar-item ">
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
         <div class="sidebar-item active">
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
                    <h4 class="animated fadeIn">Configurações da Conta</h4>
                </div>
                
                <!-- Seção Foto de Perfil -->
                <div class="config-section border rounded">
                    <div class="config-header border-bottom p-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-user-circle me-2"></i>Foto de Perfil
                        </h6>
                    </div>
                    <div class="p-4 text-center">
                        <div class="photo-upload-container mb-3">
                            <img src="" 
                                 alt="Foto de perfil" class="profile-photo" id="profilePhoto">
                            <div class="photo-overlay" onclick="document.getElementById('photoInput').click()">
                                <i class="fas fa-camera text-white fa-2x"></i>
                            </div>
                            <input type="file" id="photoInput" accept="image/*" style="display: none;">
                        </div>
                        <p class="text-muted">Clique na foto para alterar</p>
                        <small class="text-muted">Formatos aceitos: JPG, PNG. Tamanho máximo: 2MB</small>
                    </div>
                </div>

                <!-- Seção Informações Pessoais -->
                <div class="config-section border rounded mt-4">
                    <div class="config-header border-bottom p-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-user-edit me-2"></i>Informações Pessoais
                        </h6>
                    </div>
                    <div class="p-4">
                        <form id="formInformacoes">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="telefone" class="form-label fw-semibold">Telefone</label>
                                    <input type="tel" class="form-control" id="telefone" 
                                           name="telefone" value="" placeholder="(00) 00000-0000">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">E-mail</label>
                                    <input type="email" class="form-control" id="email" 
                                           name="email" value="" placeholder="seu@email.com" required>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="nome" class="form-label fw-semibold">Nome Completo</label>
                                    <input type="text" class="form-control" id="nome" 
                                           name="nome" value="" placeholder="Seu nome completo" required>
                                </div>
                            </div>
                            
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary btn-save">
                                    <i class="fas fa-save me-2"></i>Salvar Informações
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Seção Alterar Senha -->
               <div class="config-section border rounded mt-4">
    <div class="config-header border-bottom p-3">
        <h6 class="mb-0 fw-bold">
            <i class="fas fa-lock me-2"></i>Alterar Senha
        </h6>
    </div>
    <div class="p-4">
        <form id="formSenha">
            <div class="row mb-4">
                <div class="col-md-12">
                    <label for="senhaAtual" class="form-label fw-semibold">Senha Atual</label>
                    <div class="input-group-custom">
                        <input type="password" class="form-control" id="senhaAtual" name="senhaAtual" placeholder="Digite sua senha atual" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('senhaAtual')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="novaSenha" class="form-label fw-semibold">Nova Senha</label>
                    <div class="input-group-custom">
                        <input type="password" class="form-control" id="novaSenha" name="novaSenha" placeholder="Nova senha" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('novaSenha')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <small class="text-muted">Mínimo 8 caracteres</small>
                    <div id="passwordStrengthFeedback" class="mt-2 small text-danger"></div>
                </div>
                <div class="col-md-6">
                    <label for="confirmarSenha" class="form-label fw-semibold">Confirmar Nova Senha</label>
                    <div class="input-group-custom">
                        <input type="password" class="form-control" id="confirmarSenha" name="confirmarSenha" placeholder="Confirme a nova senha" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmarSenha')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="fas fa-key me-2"></i>Alterar Senha
                </button>
            </div>
        </form>
    </div>
</div>


                <!-- Seção Configurações de Notificação -->
                <div class="config-section border rounded mt-4">
                    <div class="config-header border-bottom p-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-bell me-2"></i>Notificações
                        </h6>
                    </div>
                    <div class="p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="notifVendas" checked>
                                    <label class="form-check-label fw-semibold" for="notifVendas">
                                        Notificações de Vendas
                                    </label>
                                    <small class="text-muted d-block">Receber alertas sobre novas vendas</small>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="notifClientes" checked>
                                    <label class="form-check-label fw-semibold" for="notifClientes">
                                        Notificações de Clientes
                                    </label>
                                    <small class="text-muted d-block">Alertas sobre novos clientes</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="notifEmail">
                                    <label class="form-check-label fw-semibold" for="notifEmail">
                                        E-mail
                                    </label>
                                    <small class="text-muted d-block">Receber notificações por e-mail</small>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="notifSMS">
                                    <label class="form-check-label fw-semibold" for="notifSMS">
                                        SMS
                                    </label>
                                    <small class="text-muted d-block">Receber notificações por SMS</small>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-primary btn-save" onclick="salvarNotificacoes()">
                                <i class="fas fa-save me-2"></i>Salvar Preferências
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="../../js/auth.js"></script>
    <script src="js/scriptadmin.js"></script>
    <script src="js/configuracoes/GetClients.js"></script>
   


</body>
</html>
