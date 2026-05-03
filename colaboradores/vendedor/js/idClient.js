// Função para obter o valor de um parâmetro da URL
function getParam(name) {
    const url = new URL(window.location.href);
    return url.searchParams.get(name);
}

// Obter o ID criptografado da URL
const encryptedId = getParam('id');

// Adicionar ID nos links do sidebar
if (encryptedId) {
    const links = document.querySelectorAll('.sidebar-item a');
    links.forEach(link => {
        const url = new URL(link.href, window.location.origin);
        url.searchParams.set('id', encryptedId);
        link.href = url.toString();
    });

    // Também adiciona no formulário, se existir
    const form = document.getElementById('formAdicionarCliente');
    if (form) {
        const inputHidden = document.createElement('input');
        inputHidden.type = 'hidden';
        inputHidden.name = 'id_cliente';
        inputHidden.value = encryptedId;
        form.appendChild(inputHidden);
    }
}
