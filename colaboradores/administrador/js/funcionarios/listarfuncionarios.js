function filtrarFuncionarios() {
    const termo = normalizarTexto(document.getElementById('searchInput').value);

    const resultados = funcionariosCache.filter(f =>
        normalizarTexto(f.nome).includes(termo)
    );

    renderizarFuncionarios(resultados);
}

function renderizarFuncionarios(funcionarios) {
    const tbody = document.getElementById('funcionariosTableBody');
    tbody.innerHTML = '';

    if (funcionarios.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    Nenhum funcionário encontrado.
                </td>
            </tr>
        `;
        return;
    }

    funcionarios.forEach(funcionario => {
        const statusClass = funcionario.status === 'ativo' ? 'status-ativo' :
                            funcionario.status === 'ferias' ? 'status-ferias' :
                            funcionario.status === 'licenca' ? 'status-licenca' : 'status-outro';

        const statusText = funcionario.status.charAt(0).toUpperCase() + funcionario.status.slice(1);

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <img src="${funcionario.foto}" class="funcionario-foto" alt="Foto de ${funcionario.nome}">
            </td>
            <td>
                <div>
                    <strong>${funcionario.nome}</strong><br>
                    <small class="text-muted">${funcionario.email || '-'}</small>
                </div>
            </td>
         
            <td class="text-capitalize">${funcionario.departamento}</td>
            <td>
                <div>
                    <small>${funcionario.telefone || '-'}</small><br>
                    <small class="text-muted">${funcionario.endereco}</small>
                </div>
            </td>
            <td>
                <span class="status-badge ${statusClass}">${statusText}</span>
            </td>
            
           <td style="white-space: nowrap;">
    <button class="btn btn-sm btn-outline-primary me-1" onclick="verDetalhes(${funcionario.id})">
        <i class="fas fa-eye"></i>
    </button>
    <button class="btn btn-sm btn-outline-warning me-1" onclick="editarFuncionario(${funcionario.id})">
        <i class="fas fa-edit"></i>
    </button>
    <button class="btn btn-sm btn-outline-danger me-1" onclick="excluirFuncionario(${funcionario.id})">
        <i class="fas fa-trash"></i>
    </button>
</td>


        `;
        tbody.appendChild(tr);
    });
}

async function carregarFuncionarios() {
    const tbody = document.getElementById('funcionariosTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="7" class="text-center text-muted py-4">Carregando funcionários...</td>
        </tr>
    `;

    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/funcionarios/get_funcionarios.php');
        const result = await response.json();

        if (!result.success || !Array.isArray(result.data)) {
            throw new Error('Erro ao carregar funcionários');
        }

        const funcionarios = result.data;
        funcionariosCache = funcionarios; // Salva para filtro

        tbody.innerHTML = '';

        if (funcionarios.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Nenhum funcionário encontrado.
                    </td>
                </tr>
            `;
            return;
        }

        renderizarFuncionarios(funcionarios);

    } catch (error) {
        console.error('Erro ao carregar funcionários:', error);
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-danger py-4">
                    Erro ao carregar funcionários.
                </td>
            </tr>
        `;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    carregarFuncionarios();

    document.getElementById('searchInput').addEventListener('input', filtrarFuncionarios);
    document.getElementById('searchButton').addEventListener('click', filtrarFuncionarios);
});


 async function verDetalhes(id) {
    try {
        const response = await fetch(`https://mygestorexample.codesky.com.br/back/administrador/funcionarios/get_funcionario_detalhe.php?id=${id}`);
        const result = await response.json();

        if (!result.success || !result.data) {
            Swal.fire('Erro', 'Não foi possível carregar os detalhes do funcionário.', 'error');
            return;
        }

        const funcionario = result.data;
        const conteudo = document.getElementById('conteudoModalDetalhesFuncionario');
        
        // Primeiro preenche o conteúdo
        conteudo.innerHTML = `
           <div class="employee-modal-content">
        <!-- Cabeçalho Premium -->
        <div class="employee-header">
            <div class="header-background"></div>
            <div class="header-content">
                <div class="employee-avatar">
                    <img src="${funcionario.foto}" alt="Foto do funcionário" class="avatar-img">
                    <div class="status-indicator ${funcionario.status}">
                        <div class="status-pulse"></div>
                    </div>
                </div>
                <div class="employee-info">
                    <h3 class="employee-name">${funcionario.nome}</h3>
                   
                    <div class="employee-meta">
                        <span class="status-badge status-${funcionario.status}">
                            <i class="fas fa-circle status-icon"></i>
                            ${funcionario.status.charAt(0).toUpperCase() + funcionario.status.slice(1)}
                        </span>
                        <span class="department-badge">
                            <i class="fas fa-building"></i>
                            ${funcionario.departamento.charAt(0).toUpperCase() + funcionario.departamento.slice(1)}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid de Informações -->
        <div class="info-grid">
            <!-- Informações de Contato -->
            <div class="info-section contact-section">
                <div class="section-title">
                    <div class="title-icon contact-icon">
                        <i class="fas fa-address-card"></i>
                    </div>
                    <h4>Contato</h4>
                </div>
                <div class="info-items">
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">E-mail</span>
                            <span class="item-value">${funcionario.email || 'Não informado'}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Telefone</span>
                            <span class="item-value">${funcionario.telefone || 'Não informado'}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações Pessoais -->
            <div class="info-section personal-section">
                <div class="section-title">
                    <div class="title-icon personal-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h4>Dados Pessoais</h4>
                </div>
                <div class="info-items">
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-birthday-cake"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Nascimento</span>
                            <span class="item-value">${funcionario.data_nascimento ? new Date(funcionario.data_nascimento).toLocaleDateString('pt-BR') : 'Não informado'}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Endereço</span>
                            <span class="item-value">${funcionario.endereco || 'Não informado'}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações Profissionais -->
            <div class="info-section professional-section">
                <div class="section-title">
                    <div class="title-icon professional-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h4>Informações Profissionais</h4>
                </div>
                <div class="info-items">
                    <div class="info-item salary-item">
                        <div class="item-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Salário</span>
                            <span class="item-value salary-value">
                                R$ ${funcionario.salario ? parseFloat(funcionario.salario).toLocaleString('pt-BR', {minimumFractionDigits: 2}) : '0,00'}
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Admissão</span>
                            <span class="item-value">${funcionario.tempo_empresa ? new Date(funcionario.tempo_empresa).toLocaleDateString('pt-BR') : 'Não informado'}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        `;
        
        // Depois obtém a instância do modal e mostra
        const modalElement = document.getElementById('modalDetalhesFuncionario');
        const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
        modal.show();

    } catch (error) {
        console.error('Erro ao buscar detalhes:', error);
        Swal.fire('Erro', 'Erro ao buscar os detalhes.', 'error');
    }
}


async function editarFuncionario(id) {
    try {
        const response = await fetch(`https://mygestorexample.codesky.com.br/back/administrador/funcionarios/visualizacao_funcionario.php?id=${id}`);
        const result = await response.json();

        if (result.success) {
            const funcionario = result.data;

            document.getElementById('idFuncionario').value = funcionario.id;

            document.querySelector('input[name="nome"]').value = funcionario.nome || '';
            document.querySelector('input[name="email"]').value = funcionario.email || '';
            document.querySelector('input[name="telefone"]').value = funcionario.telefone || '';
            document.querySelector('input[name="data_nascimento"]').value = funcionario.data_nascimento || '';
            document.querySelector('select[name="departamento"]').value = funcionario.departamento || '';
            document.querySelector('select[name="status"]').value = funcionario.status || '';
            document.querySelector('input[name="cpf"]').value = funcionario.cpf || '';
            document.querySelector('input[name="rg"]').value = funcionario.rg || '';
            document.querySelector('input[name="tempo_empresa"]').value = funcionario.tempo_empresa || '';

            // Endereço
            document.getElementById('cep').value = funcionario.cep || '';
            document.getElementById('rua').value = funcionario.rua || '';
            document.getElementById('numero').value = funcionario.numero || '';
            document.getElementById('bairro').value = funcionario.bairro || '';
            document.getElementById('referencia').value = funcionario.referencia || '';
            document.getElementById('cidade').value = funcionario.cidade || '';
            document.getElementById('uf').value = funcionario.uf || '';

            // Foto
            if (funcionario.foto) {
                document.getElementById('previewFoto').src = funcionario.foto;
            } else {
                document.getElementById('previewFoto').src = 'https://via.placeholder.com/120x120/e5e7eb/6b7280?text=👤';
            }

            // Exibir o modal
            const modal = new bootstrap.Modal(document.getElementById('modalEditarFuncionario'));
            modal.show();
        } else {
            Swal.fire('Erro', result.message || 'Funcionário não encontrado.', 'error');
        }
    } catch (error) {
        console.error('Erro ao carregar funcionário:', error);
        Swal.fire('Erro', 'Falha ao carregar os dados.', 'error');
    }
}
// Envio do formulário de edição
document.getElementById('formEdicaoFuncionario').addEventListener('submit', async function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/funcionarios/edicao_funcionario.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            Swal.fire('Sucesso', result.message || 'Funcionário atualizado com sucesso.', 'success').then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Erro', result.message || 'Falha ao atualizar funcionário.', 'error');
        }
    } catch (error) {
        console.error('Erro ao atualizar funcionário:', error);
        Swal.fire('Erro', 'Falha na requisição.', 'error');
    }
});



        // Função para excluir funcionário
      async function excluirFuncionario(id, nome) {
    Swal.fire({
        title: 'Confirmar exclusão',
        text: `Deseja realmente excluir ${nome}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const formData = new FormData();
                formData.append('id', id);

                const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/funcionarios/excluir_funcionario.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    // Atualizar a lista (recarregar os funcionários do banco, por exemplo)
                    carregarFuncionarios();

                    Swal.fire('Excluído!', result.message || 'Funcionário excluído com sucesso.', 'success');
                } else {
                    Swal.fire('Erro', result.message || 'Falha ao excluir funcionário.', 'error');
                }
            } catch (error) {
                console.error('Erro ao excluir funcionário:', error);
                Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
            }
        }
    });
}
