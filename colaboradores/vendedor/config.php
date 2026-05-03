<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor Colaborators</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="../../assets/img/android-chrome-192x192.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <style>
        /* Garantir que todos os elementos respondam ao tema */
        body {
            background: var(--bs-body-bg);
            color: var(--bs-body-color);
            transition: all 0.3s ease;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--bs-border-color);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        [data-bs-theme="dark"] .profile-photo {
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
        }

        .photo-upload-container {
            position: relative;
            display: inline-block;
        }

        .photo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            cursor: pointer;
        }

        .photo-upload-container:hover .photo-overlay {
            opacity: 1;
        }

        .config-section {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid var(--bs-border-color);
            margin-bottom: 2rem;
            background: var(--bs-body-bg);
            transition: all 0.3s ease;
        }
        
        [data-bs-theme="dark"] .config-section {
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .config-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1.5rem;
        }
        
        .form-control-custom {
            border: 2px solid var(--bs-border-color);
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: var(--bs-body-bg);
            color: var(--bs-body-color);
        }
        
        .form-control-custom:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: var(--bs-body-bg);
            color: var(--bs-body-color);
        }

        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: transform 0.2s ease;
            color: white;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--bs-secondary);
            cursor: pointer;
            z-index: 10;
            transition: color 0.3s ease;
        }
        
        .password-toggle:hover {
            color: var(--bs-primary);
        }

        .input-group-custom {
            position: relative;
        }

        /* Estilos para sidebar e header */
        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: var(--bs-body-bg);
            border-bottom: 1px solid var(--bs-border-color);
            display: flex;
            align-items: center;
            padding: 0 1rem;
            z-index: 1000;
            color: var(--bs-body-color);
            transition: all 0.3s ease;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 60px;
            width: 250px;
            height: calc(100vh - 60px);
            background: var(--bs-body-bg);
            border-right: 1px solid var(--bs-border-color);
            padding: 1rem;
            overflow-y: auto;
            z-index: 999;
            transition: all 0.3s ease;
            color: var(--bs-body-color);
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-item {
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            color: var(--bs-body-color);
        }

        .sidebar-item:hover {
            background: var(--bs-secondary-bg);
            color: var(--bs-body-color);
        }

        .sidebar-item.active {
            background: var(--bs-primary);
            color: var(--bs-white);
        }

        .sidebar-item a {
            color: inherit;
            text-decoration: none;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .sidebar-item a:hover {
            color: inherit;
        }

        .sidebar-item i {
            margin-right: 0.5rem;
            width: 20px;
        }

        .content {
            margin-left: 250px;
            margin-top: 60px;
            padding: 2rem;
            transition: all 0.3s ease;
            background: var(--bs-body-bg);
            color: var(--bs-body-color);
            min-height: calc(100vh - 60px);
        }

        .content.expanded {
            margin-left: 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .content {
                margin-left: 0;
            }
        }

        /* Estilos adicionais para garantir compatibilidade total com temas */
        .card, .config-section {
            background: var(--bs-body-bg);
            border-color: var(--bs-border-color);
        }

        .form-control {
            background: var(--bs-body-bg);
            border-color: var(--bs-border-color);
            color: var(--bs-body-color);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: var(--bs-body-bg);
            border-color: var(--bs-primary);
            color: var(--bs-body-color);
            box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.25);
        }

        .text-muted {
            color: var(--bs-secondary-color) !important;
        }

        .btn-outline-secondary {
            border-color: var(--bs-border-color);
            color: var(--bs-body-color);
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            background: var(--bs-secondary-bg);
            border-color: var(--bs-border-color);
            color: var(--bs-body-color);
        }

        .form-check-input:checked {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }

        .form-check-input:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.25);
        }

        /* Ajustes para o tema escuro */
        [data-bs-theme="dark"] .form-control {
            background-color: var(--bs-dark);
            border-color: var(--bs-gray-600);
            color: var(--bs-gray-100);
        }

        [data-bs-theme="dark"] .form-control:focus {
            background-color: var(--bs-dark);
            border-color: var(--bs-primary);
            color: var(--bs-gray-100);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Header -->
            <header class="main-header">
                <!-- Botão para telas maiores -->
                <button id="sidebarToggle" class="btn btn-sm btn-outline-secondary me-3 d-none d-md-block">
                    <i class="fas fa-bars"></i>
                </button>
            
                <!-- Botão para telas menores -->
                <button id="mobileToggle" class="btn btn-sm btn-outline-secondary me-3 d-block d-md-none">
                    <i class="fas fa-bars"></i>
                </button>
            
                <div class="d-flex align-items-center">
                    <i class="fas fa-cog me-2"></i>
                    <h5 class="mb-0 d-none d-md-block">Configurações</h5>
                </div>
                <div class="ms-auto d-flex align-items-center">
                    <button class="btn btn-sm btn-outline-secondary theme-switch" id="themeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
            </header>
        
            <!-- Sidebar -->
             <div class="sidebar" id="sidebar">
                <div class="sidebar-items mt-2">
                    <div class="sidebar-item">
                       <a href="vendas"><i class="fas fa-car me-2"></i> <span>Veiculos</span></a>
                    </div>
                    <div class="sidebar-item ">
                        <a href="clientes"> <i class="fas fa-users"></i> <span>Clientes</span></a>
                    </div>
                <div class="sidebar-item">
                        <a href="notifications"><i class="fas fa-handshake me-2"></i> <span>Minhas vendas</span></a>
                    </div>
                  
                    <div class="sidebar-item active">
                       <a href="config"><i class="fas fa-cog"></i> <span>Configurações</span></a>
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
    <script src="js/idClient.js"></script>
    <script src="js/GetClients.js"></script>
   


</body>
</html>
