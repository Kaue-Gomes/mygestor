<!doctype html>
<html lang="pt-br">
  <head>
  	<title>Login MyGestor</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link href="https://unpkg.com/intro.js/minified/introjs.min.css" rel="stylesheet"/>
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
	<link rel="stylesheet" href="css/style.css">
	 <!-- Favicon padrão -->
<link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
<link rel="shortcut icon" href="assets/img/favicon.ico" type="image/x-icon">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
<!-- PNGs para navegadores modernos -->
<link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon-16x16.png">
<link rel="icon" type="image/png" sizes="192x192" href="assets/img/android-chrome-192x192.png">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<!-- Apple Touch Icon (iPhones, iPads) -->
<link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

<!-- Manifesto para PWA (Progressive Web App) -->


<!-- Meta para tema em Android e Windows -->
<meta name="theme-color" content="#ffffff">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="assets/img/mstile-144x144.png">

	</head>
	<body>
	<!-- DONO -->
<section class="ftco-section" data-step="1" data-intro="Se você é o dono da empresa, inicie o login por aqui.">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12 col-lg-10">
        <div class="wrap d-md-flex">
          <div class="img" style="background-image: url(assets/img/LOGO_MYGESTOR.jpeg);"></div>
          <div class="login-wrap p-4 p-md-5" data-step="2" data-intro="Digite o seu email e senha cadastrados como dono da empresa.">
            <div class="d-flex">
              <div class="w-100">
                <h3 class="mb-4">Login</h3>
              </div>
              <div class="w-100">
                <p class="social-media d-flex justify-content-end">
                  <a href="#" class="social-icon d-flex align-items-center justify-content-center" onclick="startTutorialDono()" title="Ajuda">
                    <span class="fa fa-question-circle"></span>
                  </a>
                </p>
              </div>
            </div>
            <form id="donoForm">
                <div class="form-group mb-3">
                  <label class="label" for="emailDono">Email</label>
                  <input type="text" id="emailDono" class="form-control" placeholder="Email" required>
                </div>
                <div class="form-group mb-3">
                  <label class="label" for="senhaDono">Senha</label>
                  <input type="password" id="senhaDono" class="form-control" placeholder="Insira sua senha" required>
                </div>
                <!-- Área para mensagens de erro -->
                <div id="donoError" class="mb-3" style="display: none;"></div>
                <div class="form-group">
                  <button type="button" class="form-control btn btn-primary rounded submit px-3" onclick="loginDono()">Logar</button>
                </div>
                <div class="form-group d-md-flex">
                  <div class="w-50 text-left">
                    <label class="checkbox-wrap checkbox-primary mb-0">Lembrar-me
                      <input type="checkbox" id="lembrarDono" checked>
                      <span class="checkmark"></span>
                    </label>
                  </div>
                </div>
              </form>
            <div class="form-group text-center" data-step="3" data-intro="E se você não for o dono? Clique aqui se for um de nossos colaboradores.">
              <p class="text-muted">
                É um de nós?
                <a href="#" style="color: blue;" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#loginModal">Acesse sua conta</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MODAL DE LOGIN -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header" data-intro="Bem-vindo! Aqui começa o acesso ao sistema." data-step="1">
        <h5 class="modal-title" id="loginModalLabel">Acesso ao Sistema</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body p-0">
        <ul class="nav nav-tabs" id="loginTabs" role="tablist" data-intro="Escolha se deseja entrar como Vendedor ou Administrador." data-step="2">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="vendedor-tab" data-bs-toggle="tab" data-bs-target="#vendedor" type="button" role="tab" aria-controls="vendedor" aria-selected="true">Vendedor</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab" aria-controls="admin" aria-selected="false">Administrador</button>
          </li>
        </ul>

        <div class="tab-content" id="loginTabsContent">
          <!-- Vendedor -->
          <div class="tab-pane fade show active" id="vendedor" role="tabpanel" aria-labelledby="vendedor-tab">
            <div class="d-flex justify-content-center align-items-center p-4" style="min-height: 300px;">
              <div class="login-form w-100" style="max-width: 400px;" data-intro="Aqui você insere os dados de login do Vendedor." data-step="3">
              <form id="vendedorForm">
  <div class="form-group">
    <label for="vendedorUsuario" class="form-label">Usuário</label>
    <input type="text" class="form-control mt-2" id="vendedorUsuario" placeholder="Digite seu usuário">
  </div>
  <div class="form-group">
    <label for="vendedorSenha" class="form-label">Senha</label>
    <input type="password" class="form-control mt-2" id="vendedorSenha" placeholder="Digite sua senha">
  </div>
  <!-- Área para mensagens de erro -->
  <div id="vendedorError" class="mb-3" style="display: none;"></div>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="lembrarVendedor">
      <label class="form-check-label" for="lembrarVendedor">Lembrar-me</label>
    </div>
    <a href="#" class="forgotten-password">Esqueceu a senha?</a>
  </div>
  <div class="form-group">
    <button type="button" class="btn btn-primary w-100" onclick="login('usuario')" data-intro="Clique aqui para entrar como Vendedor." data-step="4">Entrar como Vendedor</button>
  </div>
</form>
              </div>
            </div>
          </div>

          <!-- Botão tutorial -->
          <button class="btn btn-info position-fixed bottom-0 end-0 m-4 rounded-circle shadow" type="button" onclick="startTutorialColaborador()" title="Ajuda">
            <i class="bi bi-question-lg fs-4"></i>
          </button>

          <!-- Administrador -->
          <div class="tab-pane fade" id="admin" role="tabpanel" aria-labelledby="admin-tab">
            <div class="d-flex justify-content-center align-items-center p-4" style="min-height: 300px;">
              <div class="login-form w-100" style="max-width: 400px;" data-intro="Aqui você insere os dados de login do Administrador." data-step="5">
              <form id="adminForm">
  <div class="form-group">
    <label for="adminUsuario" class="form-label">ID de Administrador</label>
    <input type="text" class="form-control mt-2" id="adminUsuario" placeholder="Digite seu ID">
  </div>
  <div class="form-group">
    <label for="adminSenha" class="form-label">Senha</label>
    <input type="password" class="form-control mt-2" id="adminSenha" placeholder="Digite sua senha">
  </div>
  <!-- Área para mensagens de erro -->
  <div id="adminError" class="mb-3" style="display: none;"></div>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="lembrarAdmin">
      <label class="form-check-label" for="lembrarAdmin">Lembrar-me</label>
    </div>
    <a href="#" class="forgotten-password">Esqueceu a senha?</a>
  </div>
  <div class="form-group">
    <button type="button" class="btn btn-success w-100" onclick="login('administrador')" data-intro="Clique aqui para entrar como Administrador." data-step="6">Entrar como Administrador</button>
  </div>
</form>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </div>
    </div>
  </div>
</div>
	<!--************* FIM DO MODAL************************************-->
	<script src="js/logback.js"></script>
	<script src="https://unpkg.com/intro.js/minified/intro.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script> 
  <script src="js/jquery.min.js"></script>
  <script src="js/popper.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>
  <script src="js/alternance.js"></script>
  <script src="https://unpkg.com/intro.js/minified/intro.min.js"></script>


	</body>
</html>

