
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyGestor Colaborators</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styleclients.css">
          <link rel="icon" type="image/x-icon" href="../../assets/img/android-chrome-192x192.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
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
                    <h5 class="mb-0 d-none d-md-block">Visão geral</h5>
                    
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
                       <a href="vendas"><i class="fas fa-car me-2"></i> <span>Veiculos</span></a>
                    </div>
                    <div class="sidebar-item active">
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
            <div class="content" id="content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="animated fadeIn">Clientes</h4>
                    
                    <div class="d-md-flex d-none align-items-center">
                        
                    </div>
                </div>
                   
            <!-- Formulário com campo oculto para data e hora do cadastro -->
<div id="formClienteContainer" class="col-12" style="display: none;">
    <div class="card h-100 shadow-sm border-0 rounded-lg">
        <div class="card-header bg-gradient-primary text-white border-0 d-flex justify-content-between align-items-center py-3">
            <h6 class="mb-0 fw-bold">
                <i class="fas fa-user-plus me-2"></i>Clientes
            </h6>
        </div>
        <div class="card-body p-4">
            <form id="formAdicionarCliente" method="POST" action="../../back/vendedor/save_clients.php">
                <!-- Campo oculto para a data de cadastro -->
                <input type="hidden" id="data_cadastro" name="data_cadastro">
                
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label for="nome" class="form-label fw-semibold">
                            Nome
                        </label>
                        <input type="text" class="form-control form-control-lg border-0" id="nome" name="nome" required>
                        <input type="hidden" id="id_cliente" name="id_cliente">
                    </div>
                    <div class="col-md-4">
                        <label for="rg" class="form-label fw-semibold">
                            RG
                        </label>
                        <input type="text" class="form-control form-control-lg border-0" id="rg" name="rg" maxlength="12">
                    </div>
                    <div class="col-md-4">
                        <label for="cpf" class="form-label fw-semibold">
                            CPF
                        </label>
                        <input type="text" class="form-control form-control-lg border-0" id="cpf" name="cpf" maxlength="14" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label for="email" class="form-label fw-semibold">
                            E-mail
                        </label>
                        <input type="email" class="form-control form-control-lg border-0" id="email" name="email">
                    </div>
                    <div class="col-md-4">
                        <label for="numero" class="form-label fw-semibold">
                            Número de Telefone
                        </label>
                        <input type="tel" class="form-control form-control-lg border-0" id="numero" name="numero">
                    </div>
                    <div class="col-md-4">
                        <label for="avaliacao" class="form-label fw-semibold">
                            Avaliação
                        </label>
                        <select class="form-select form-select-lg border-0" id="avaliacao" name="avaliacao">
                            <option value="">Selecione</option>
                            <option value="1">1 estrela</option>
                            <option value="2">2 estrelas</option>
                            <option value="3">3 estrelas</option>
                            <option value="4">4 estrelas</option>
                            <option value="5">5 estrelas</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="como_conheceu" class="form-label fw-semibold">
                        Como nos conheceu?
                    </label>
                    <input type="text" class="form-control form-control-lg border-0" id="como_conheceu" name="como_conheceu">
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-outline-info btn-lg" data-bs-toggle="modal" data-bs-target="#modalEndereco">
                        <i class="fas fa-map-marker-alt me-1"></i>Adicionar Endereço
                    </button>

                    <div class="text-end">
                        <button type="reset" class="btn btn-outline-secondary me-2 btn-lg px-4">
                            <i class="fas fa-times-circle me-1"></i>Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i>Salvar Cliente
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEndereco" tabindex="-1" aria-labelledby="modalEnderecoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-lg">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="modalEnderecoLabel"><i class="fas fa-map-marker-alt me-2"></i>Adicionar Endereço</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="formEndereco">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="cep" class="form-label">CEP</label>
                            <input type="text" class="form-control" id="cep" name="cep">
                        </div>
                        <div class="col-md-6">
                            <label for="rua" class="form-label">Rua</label>
                            <input type="text" class="form-control" id="rua" name="rua">
                        </div>
                        <div class="col-md-2">
                            <label for="numero_endereco" class="form-label">Número</label>
                            <input type="text" class="form-control" id="numero_endereco" name="numero_endereco">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="bairro" class="form-label">Bairro</label>
                            <input type="text" class="form-control" id="bairro" name="bairro">
                        </div>
                        <div class="col-md-6">
                            <label for="cidade" class="form-label">Cidade</label>
                            <input type="text" class="form-control" id="cidade" name="cidade">
                        </div>
                        <div class="col-md-2">
                            <label for="estado" class="form-label">Estado</label>
                            <input type="text" class="form-control" id="estado" name="estado">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Salvar Endereço</button>
            </div>
        </div>
    </div>
</div>

<!-- Card de Lista de Clientes -->
<div class="card mt-4 shadow-sm border-0 rounded-lg">
  <div class="card-header bg-gradient-primary text-white border-0 py-3 d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-bold"><i class="fas fa-users me-2"></i>Lista de Clientes</h6>
    <button id="btnToggleCliente" class="btn btn-light btn-sm mb-3">
      <i class="fas fa-plus me-1"></i> Adicionar Cliente
    </button>
  </div>
  <div class="card-body p-4">
    <!-- Campo de pesquisa -->
    <div class="mb-3">
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-search"></i></span>
        <input type="text" class="form-control" placeholder="Pesquisar cliente..." id="pesquisaCliente">
        <button class="btn btn-primary" type="button" id="btnPesquisar">Buscar</button>
      </div>
    </div>

    <!-- Tabela de clientes -->
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Nome</th>
            <th>RG</th>
            <th>CPF</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody id="tabela-clientes">
          <template id="cliente-template">
            <tr>
              <td data-field="nome">-</td>
              <td data-field="rg">-</td>
              <td data-field="cpf">-</td>
              <td data-field="email">-</td>
              <td data-field="numero">-</td>
              <td>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm btn-primary btn-editar" data-id="">
                    <i class="fas fa-edit"></i> Editar
                  </button>
                  <button class="btn btn-sm btn-danger btn-excluir" data-id="">
                    <i class="fas fa-trash-alt"></i> Excluir
                  </button>
                </div>
              </td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>

    <!-- Formulário de edição de cliente -->
    <div id="editarClienteSection" class="card p-4 mt-4 border rounded d-none">
      <h5 class="mb-3">Editar Cliente</h5>
      <form id="formEditarCliente" class="row g-3">
        <input type="hidden" id="edit-id" name="id">
        <div class="col-md-6">
          <label for="edit-nome" class="form-label">Nome</label>
          <input type="text" class="form-control" id="edit-nome" name="nome" required>
        </div>
        <div class="col-md-6">
          <label for="edit-email" class="form-label">Email</label>
          <input type="email" class="form-control" id="edit-email" name="email">
        </div>
        <div class="col-md-6">
          <label for="edit-cpf" class="form-label">CPF</label>
          <input type="text" class="form-control" id="edit-cpf" name="cpf">
        </div>
        <div class="col-md-6">
          <label for="edit-rg" class="form-label">RG</label>
          <input type="text" class="form-control" id="edit-rg" name="rg">
        </div>
        <div class="col-md-6">
          <label for="edit-telefone" class="form-label">Telefone</label>
          <input type="text" class="form-control" id="edit-telefone" name="telefone">
        </div>
        <div class="col-12 d-flex justify-content-between mt-3">
        
            <button type="button" class="btn btn-secondary me-2" id="cancelarEdicao">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar alterações</button>
          </div>
        </div>
      </form>
    </div>

   
    <!-- Loader -->
    <div id="loader" class="d-none text-center py-4">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="mt-2">Carregando clientes...</p>
    </div>

    <!-- Mensagem de erro -->
    <div id="mensagem-alerta" class="alert alert-danger d-none"></div>
  </div>
</div>
<!-- Bibliotecas JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script src="https://unpkg.com/imask"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

<script src="../../js/auth.js"></script>
<script src="js/idClient.js"></script>
<script src="js/scriptClients.js"></script>



<script>
// ================= Funções Globais (Tema e Menu) ================= //
document.addEventListener('DOMContentLoaded', function() {
  // Toggle do Menu Lateral
  const sidebarToggle = document.body.querySelector('#sidebarToggle');
  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', event => {
      event.preventDefault();
      document.body.classList.toggle('sb-sidenav-toggled');
      localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
    });
  }
    
  // Controle do Tema (Claro/Escuro)
  const themeToggle = document.getElementById('theme-toggle');
  if (themeToggle) {
    // Verificar preferência salva
    const currentTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', currentTheme);
    
    // Atualizar ícone
    updateThemeIcon(currentTheme);
    
    themeToggle.addEventListener('click', () => {
      const newTheme = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-bs-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      updateThemeIcon(newTheme);
    });
  }

  function updateThemeIcon(theme) {
    if (themeToggle) {
      themeToggle.innerHTML = theme === 'dark' 
        ? '<i class="fas fa-sun"></i>' 
        : '<i class="fas fa-moon"></i>';
    }
  }
});

// ================= Gestão de Clientes ================= //
document.addEventListener('DOMContentLoaded', () => {
  const elementos = {
    tabela: document.getElementById('tabela-clientes'),
    loader: document.getElementById('loader'),
    mensagem: document.getElementById('mensagem-alerta'),
    template: document.getElementById('cliente-template'),
    formSection: document.getElementById('editarClienteSection'),
    pesquisa: document.getElementById('pesquisaCliente'),
    btnPesquisar: document.getElementById('btnPesquisar'),
    modal: {
      id: document.getElementById('edit-id'),
      nome: document.getElementById('edit-nome'),
      email: document.getElementById('edit-email'),
      cpf: document.getElementById('edit-cpf'),
      rg: document.getElementById('edit-rg'),
      telefone: document.getElementById('edit-telefone'),
      form: document.getElementById('formEditarCliente'),
    },
    btnCancelar: document.getElementById('cancelarEdicao')
  };

  let listaClientes = [];

  function mostrarErro(msg) {
    elementos.mensagem.textContent = msg;
    elementos.mensagem.classList.remove('d-none');
    setTimeout(() => elementos.mensagem.classList.add('d-none'), 5000);
  }

  function toggleLoader(mostrar) {
    elementos.loader.classList.toggle('d-none', !mostrar);
  }

  function renderizarClientes(clientes) {
    elementos.tabela.innerHTML = '';

    if (clientes.length === 0) {
      elementos.tabela.innerHTML = '<tr><td colspan="6" class="text-center">Nenhum cliente encontrado</td></tr>';
      return;
    }

    clientes.forEach(cliente => {
      const clone = elementos.template.content.cloneNode(true);
      const tr = clone.querySelector('tr');

      tr.querySelector('[data-field="nome"]').textContent = cliente.nome || '-';
      tr.querySelector('[data-field="rg"]').textContent = cliente.rg || '-';
      tr.querySelector('[data-field="cpf"]').textContent = cliente.cpf || '-';
      tr.querySelector('[data-field="email"]').textContent = cliente.email || '-';
      tr.querySelector('[data-field="numero"]').textContent = cliente.numero || '-';

      const btnEditar = tr.querySelector('.btn-editar');
      btnEditar.dataset.id = cliente.id;
      btnEditar.addEventListener('click', () => abrirFormularioEdicao(cliente.id));

      const btnExcluir = tr.querySelector('.btn-excluir');
      btnExcluir.dataset.id = cliente.id;
      btnExcluir.addEventListener('click', () => confirmarExclusao(cliente.id, cliente.nome));

      elementos.tabela.appendChild(clone);
    });
  }

  async function confirmarExclusao(id, nome) {
    const resultado = await Swal.fire({
      title: 'Confirmar exclusão',
      html: `Tem certeza que deseja excluir o cliente <strong>${nome}</strong>?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Sim, excluir!',
      cancelButtonText: 'Cancelar'
    });

    if (resultado.isConfirmed) {
      try {
        toggleLoader(true);
        const formData = new FormData();
        formData.append('id', id);

        const res = await fetch('https://mygestorexample.codesky.com.br/back/vendedor/delete_cliente.php', {
          method: 'POST',
          body: formData
        });

        const resposta = await res.json();

        if (resposta.success) {
          await Swal.fire({
            title: 'Excluído!',
            text: 'O cliente foi excluído com sucesso.',
            icon: 'success'
          });
          carregarClientes();
        } else {
          throw new Error(resposta.message || 'Erro ao excluir cliente');
        }
      } catch (e) {
        Swal.fire({
          title: 'Erro!',
          text: e.message,
          icon: 'error'
        });
      } finally {
        toggleLoader(false);
      }
    }
  }

  async function carregarClientes() {
    try {
      toggleLoader(true);
              const res = await fetch('https://mygestorexample.codesky.com.br/back/vendedor/get_clients.php');
      const clientes = await res.json();
      if (!Array.isArray(clientes)) throw new Error('Dados inválidos recebidos');
      listaClientes = clientes;
      renderizarClientes(clientes);
    } catch (e) {
      mostrarErro(e.message);
    } finally {
      toggleLoader(false);
    }
  }

  elementos.btnPesquisar.addEventListener('click', () => {
    const termo = elementos.pesquisa.value.trim().toLowerCase();
    const filtrados = listaClientes.filter(cliente => 
      cliente.nome.toLowerCase().includes(termo) ||
      cliente.cpf.toLowerCase().includes(termo) ||
      cliente.email.toLowerCase().includes(termo) ||
      cliente.rg.toLowerCase().includes(termo) ||
      cliente.numero.toLowerCase().includes(termo)
    );
    renderizarClientes(filtrados);
  });

  elementos.pesquisa.addEventListener('input', () => {
    if (elementos.pesquisa.value.trim() === '') {
      renderizarClientes(listaClientes);
    }
  });

  async function abrirFormularioEdicao(id) {
    try {
      toggleLoader(true);
              const res = await fetch(`https://mygestorexample.codesky.com.br/back/vendedor/get_cliente_por_id.php?id=${id}`);
      const resultado = await res.json();

      if (!resultado.success || !resultado.data) {
        throw new Error(resultado.message || 'Cliente não encontrado');
      }

      const cliente = resultado.data;

      elementos.modal.id.value = cliente.id;
      elementos.modal.nome.value = cliente.nome || '';
      elementos.modal.email.value = cliente.email || '';
      elementos.modal.cpf.value = cliente.cpf || '';
      elementos.modal.rg.value = cliente.rg || '';
      elementos.modal.telefone.value = cliente.telefone || '';

      elementos.formSection.classList.remove('d-none');
      elementos.formSection.scrollIntoView({ behavior: 'smooth' });
    } catch (e) {
      mostrarErro(e.message);
    } finally {
      toggleLoader(false);
    }
  }

  elementos.modal.form.addEventListener('submit', async function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    try {
              const res = await fetch('https://mygestorexample.codesky.com.br/back/vendedor/update_cliente.php', {
        method: 'POST',
        body: formData
      });

      const resposta = await res.json();

      if (resposta.success) {
        elementos.formSection.classList.add('d-none');
        carregarClientes();
      } else {
        mostrarErro(resposta.message || 'Erro ao atualizar cliente.');
      }
    } catch (err) {
      mostrarErro(err.message);
    }
  });

  elementos.btnCancelar.addEventListener('click', () => {
    elementos.formSection.classList.add('d-none');
  });

  document.getElementById('btnToggleCliente').addEventListener('click', () => {
    const formContainer = document.getElementById('formClienteContainer');
    formContainer.style.display = (formContainer.style.display === 'none' || formContainer.style.display === '') ? 'block' : 'none';
  });

  carregarClientes();
});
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
