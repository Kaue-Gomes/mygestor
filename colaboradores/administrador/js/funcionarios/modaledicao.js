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
