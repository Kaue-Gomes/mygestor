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
