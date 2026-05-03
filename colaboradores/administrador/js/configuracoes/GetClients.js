document.addEventListener('DOMContentLoaded', function () {
    const idCriptografado = localStorage.getItem('user_id');

    if (!idCriptografado) {
        console.error('ID do administrador não encontrado no localStorage');
        Swal.fire('Erro!', 'ID do administrador não encontrado na sessão', 'error');
        return;
    }

    // Carregar dados do administrador
    fetch(`https://mygestorexample.codesky.com.br/back/administrador/config/configuracoes_administrador.php?id=${encodeURIComponent(idCriptografado)}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('nome').value = data.user.nome;
            document.getElementById('email').value = data.user.email;
            document.getElementById('telefone').value = data.user.telefone;
            document.getElementById('profilePhoto').src = data.user.foto || 'https://mygestorexample.codesky.com.br/back/uploads/semfoto.png';
        } else {
            Swal.fire('Erro!', data.message || 'Erro ao carregar dados do administrador', 'error');
        }
    })
    .catch(error => {
        console.error('Erro ao carregar os dados:', error);
        Swal.fire('Erro!', 'Falha na comunicação com o servidor.', 'error');
    });


    // Função para validar e enviar formulário
    function enviarFormulario(formId, formData, sucessoMsg) {
        fetch('https://mygestorexample.codesky.com.br/back/administrador/config/configuracoes_administrador.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Sucesso!', data.message || sucessoMsg, 'success');
                if (formId === 'formSenha') {
                    document.getElementById('formSenha').reset();
                    document.getElementById('passwordStrengthFeedback').innerHTML = '';
                }
                if (data.newPhotoUrl) {
                    document.getElementById('profilePhoto').src = data.newPhotoUrl;
                }
            } else {
                Swal.fire('Erro!', data.message || 'Ocorreu um erro!', 'error');
            }
        })
        .catch(error => {
            console.error('Erro na requisição:', error);
            Swal.fire('Erro!', 'Falha na comunicação com o servidor.', 'error');
        });
    }

    // Formulário Informações
    document.getElementById('formInformacoes').addEventListener('submit', function (e) {
        e.preventDefault();
        const nome = document.getElementById('nome').value.trim();
        const email = document.getElementById('email').value.trim();
        const telefone = document.getElementById('telefone').value.trim();

        if (!nome || !email) {
            Swal.fire('Erro!', 'Por favor, preencha todos os campos obrigatórios!', 'error');
            return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i.test(email)) {
            Swal.fire('Erro!', 'Por favor, insira um e-mail válido!', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('action', 'update_info');
        formData.append('user_id', idCriptografado);
        formData.append('nome', nome);
        formData.append('email', email);
        formData.append('telefone', telefone);
        enviarFormulario('formInformacoes', formData, 'Informações atualizadas com sucesso!');
    });

    // Formulário Senha
    document.getElementById('formSenha').addEventListener('submit', function (e) {
        e.preventDefault();
        const senhaAtual = document.getElementById('senhaAtual').value;
        const novaSenha = document.getElementById('novaSenha').value;
        const confirmarSenha = document.getElementById('confirmarSenha').value;

        if (!senhaAtual || !novaSenha || !confirmarSenha) {
            Swal.fire('Erro!', 'Preencha todos os campos de senha!', 'error');
            return;
        }
        if (novaSenha !== confirmarSenha) {
            Swal.fire('Erro!', 'As senhas não coincidem!', 'error');
            return;
        }
        const checks = checkPasswordStrength(novaSenha);
        const errors = checks.filter(item => !item.check);
        if (errors.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Senha Fraca!',
                html: `<ul>${errors.map(e => `<li>${e.text}</li>`).join('')}</ul>`
            });
            return;
        }
        const formData = new FormData();
        formData.append('action', 'update_password');
        formData.append('user_id', idCriptografado);
        formData.append('senhaAtual', senhaAtual);
        formData.append('novaSenha', novaSenha);
        formData.append('confirmarSenha', confirmarSenha);
        enviarFormulario('formSenha', formData, 'Senha alterada com sucesso!');
    });

    // Upload de foto
    document.getElementById('photoInput').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!allowedTypes.includes(file.type) || file.size > 2 * 1024 * 1024) {
            Swal.fire('Erro!', 'Formato inválido ou arquivo muito grande (máx 2MB)', 'error');
            return;
        }
        const formData = new FormData();
        formData.append('action', 'update_photo');
        formData.append('user_id', idCriptografado);
        formData.append('photo', file);
        enviarFormulario('formPhoto', formData, 'Foto atualizada com sucesso!');
    });

    // Strength Check
    function checkPasswordStrength(password) {
        return [
            { check: password.length >= 8, text: "Pelo menos 8 caracteres" },
            { check: /[A-Z]/.test(password), text: "Pelo menos uma letra maiúscula" },
            { check: /[a-z]/.test(password), text: "Pelo menos uma letra minúscula" },
            { check: /[0-9]/.test(password), text: "Pelo menos um número" },
            { check: /[!@#$%^&*(),.?\":{}|<>]/.test(password), text: "Pelo menos um caractere especial" }
        ];
    }

    document.getElementById('novaSenha').addEventListener('input', function () {
        const feedbackDiv = document.getElementById('passwordStrengthFeedback');
        const password = this.value;
        const checks = checkPasswordStrength(password);
        feedbackDiv.innerHTML = '<ul>' + checks.map(c => `<li style='color:${c.check ? 'green' : 'red'}'>${c.check ? '✅' : '❌'} ${c.text}</li>`).join('') + '</ul>';
    });

    // Telefone Mask
    $(document).ready(function() {
        $('#telefone').mask('(00) 00000-0000');
    });

    // Logout
    document.getElementById('logout-button')?.addEventListener('click', function() {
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
                fetch('../../back/logout.php', { method: 'POST', credentials: 'same-origin' })
                .then(() => {
                    localStorage.clear();
                    sessionStorage.clear();
                    document.cookie.split(';').forEach(cookie => {
                        const [name] = cookie.split('=');
                        document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                    });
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
                    console.error('Erro ao fazer logout:', error);
                    Swal.fire('Erro!', 'Falha ao encerrar a sessão.', 'error');
                });
            }
        });
    });

    // Resize Sidebar Mobile
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('show');
        }
    });

    // Bootstrap Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
