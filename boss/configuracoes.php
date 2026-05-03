<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Sistema Concessionária</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/configuracoes.css">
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
            <i class="fas fa-cog me-2 fs-5"></i>
            <h5 class="mb-0">Configurações do Sistema</h5>
        </div>
        
        <div class="ms-auto d-flex align-items-center">
            <button class="btn btn-sm btn-primary-custom btn-custom me-3">
                <i class="fas fa-save me-1"></i> Salvar Configurações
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
            <div class="sidebar-item">
                <a href="estoque"><i class="fas fa-car me-2"></i> <span>Estoque</span></a>
            </div>
            <div class="sidebar-item">
                <a href="gestao-metas"><i class="fas fa-bullseye me-2"></i> <span>Gestão de Metas</span></a>
            </div>
            <div class="sidebar-item active">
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
            <h2 class="fw-bold mb-2" style="color: var(--primary-color);">Configurações do Sistema</h2>
            <p class="text-muted mb-0">Gerencie as configurações e permissões do sistema</p>
        </div>

        <!-- Configurações Gerais -->
        <section class="config-section fade-in">
            <div class="config-card">
                <h3 class="config-title">
                    <i class="fas fa-cogs me-2"></i>
                    Configurações Gerais
                </h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-bell me-2"></i>
                                Alertas para Colaboradores
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="alertasColaboradores" checked>
                                <label class="form-check-label" for="alertasColaboradores">
                                    Permitir que colaboradores recebam alertas no sistema
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-chart-line me-2"></i>
                                Ranking de Vendas
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="rankingVendas" checked>
                                <label class="form-check-label" for="rankingVendas">
                                    Exibir ranking de vendas e gráficos de performance
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-dollar-sign me-2"></i>
                                Campo Valor de Compra
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="valorCompra" checked>
                                <label class="form-check-label" for="valorCompra">
                                    Permitir adicionar valor de compra ao cadastrar veículos
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-eye me-2"></i>
                                Visualização de Dados
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="visualizacaoDados" checked>
                                <label class="form-check-label" for="visualizacaoDados">
                                    Permitir visualização completa de dados para vendedores
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Configurações de Perfil -->
        <section class="config-section fade-in">
            <div class="config-card">
                <h3 class="config-title">
                    <i class="fas fa-user-edit me-2"></i>
                    Configurações de Perfil
                </h3>
                
                <form id="formPerfil">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="nomePerfil" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" id="nomePerfil" name="nome" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="emailPerfil" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="emailPerfil" name="email" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="telefonePerfil" class="form-label">Telefone</label>
                                <input type="text" class="form-control" id="telefonePerfil" name="telefone">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="departamentoPerfil" class="form-label">Departamento</label>
                                <select class="form-select" id="departamentoPerfil" name="departamento">
                                    <option value="Vendas">Vendas</option>
                                    <option value="Administrativo">Administrativo</option>
                                    <option value="Financeiro">Financeiro</option>
                                    <option value="Técnico">Técnico</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="senhaAtual" class="form-label">Senha Atual</label>
                                <input type="password" class="form-control" id="senhaAtual" name="senhaAtual">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="novaSenha" class="form-label">Nova Senha</label>
                                <input type="password" class="form-control" id="novaSenha" name="novaSenha">
                                <small class="text-muted">Deixe em branco para manter a senha atual</small>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Atualizar Perfil
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Configurações de Notificações -->
        <section class="config-section fade-in">
            <div class="config-card">
                <h3 class="config-title">
                    <i class="fas fa-bell me-2"></i>
                    Configurações de Notificações
                </h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Notificações por E-mail</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="notificacoesEmail" checked>
                                <label class="form-check-label" for="notificacoesEmail">
                                    Receber notificações por e-mail
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Notificações Push</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="notificacoesPush" checked>
                                <label class="form-check-label" for="notificacoesPush">
                                    Receber notificações push no navegador
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Alertas de Vendas</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="alertasVendas" checked>
                                <label class="form-check-label" for="alertasVendas">
                                    Receber alertas quando houver novas vendas
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Relatórios Semanais</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="relatoriosSemanais">
                                <label class="form-check-label" for="relatoriosSemanais">
                                    Receber relatórios semanais por e-mail
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Configurações de Segurança -->
        <section class="config-section fade-in">
            <div class="config-card">
                <h3 class="config-title">
                    <i class="fas fa-shield-alt me-2"></i>
                    Configurações de Segurança
                </h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Autenticação de Dois Fatores</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="autenticacao2Fatores">
                                <label class="form-check-label" for="autenticacao2Fatores">
                                    Ativar autenticação de dois fatores
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Sessão Automática</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="sessaoAutomatica" checked>
                                <label class="form-check-label" for="sessaoAutomatica">
                                    Manter sessão ativa automaticamente
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="tempoSessao" class="form-label">Tempo de Sessão (minutos)</label>
                            <input type="number" class="form-control" id="tempoSessao" value="30" min="5" max="480">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Log de Atividades</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="logAtividades" checked>
                                <label class="form-check-label" for="logAtividades">
                                    Registrar todas as atividades do usuário
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Botões de Ação -->
        <section class="config-section fade-in">
            <div class="config-card">
                <div class="row">
                    <div class="col-md-6">
                        <button class="btn btn-primary w-100 mb-3" id="salvarConfiguracoes">
                            <i class="fas fa-save me-2"></i>
                            Salvar Todas as Configurações
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-outline-secondary w-100 mb-3" id="restaurarPadrao">
                            <i class="fas fa-undo me-2"></i>
                            Restaurar Configurações Padrão
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Scripts -->
    <script src="../../js/auth.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/scriptdefalt.js"></script>
    <script src="js/configuracoes/aplicar_configuracoes.js"></script>
    <script src="js/configuracoes/configuracoes.js"></script>
    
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
