
// TUTORIAL LOGIN DONO 
function startTutorialDono() {
  introJs().setOptions({
    steps: [
      {
        element: document.querySelector("section"),
        intro: "Se você é o dono da empresa, inicie o login por aqui.",
      },
      {
        element: document.querySelector(".login-wrap"),
        intro: "Digite o seu email e senha cadastrados como dono da empresa.",
      },
      {
        element: document.querySelector(".form-group.text-center"),
        intro: "E se você não for o dono? Clique aqui se for um de nossos colaboradores.",
      }
    ]
  }).start();
}

function startTutorialColaborador() {
  const steps = [
    {
      element: document.querySelector("#loginModal .modal-header"),
      intro: "Bem-vindo! Aqui começa o acesso ao sistema.",
    },
    {
      element: document.querySelector("#loginTabs"),
      intro: "Escolha se deseja entrar como Vendedor ou Administrador.",
    },
    {
      element: document.querySelector("#vendedor .login-form"),
      intro: "Aqui você insere os dados de login do Vendedor.",
    },
    {
      element: document.querySelector("#vendedor .btn-primary"),
      intro: "Clique aqui para entrar como Vendedor.",
    },
    {
      intro: "Agora vamos para o login do Administrador. Clique em 'Próximo'.",
    },
    {
      element: document.querySelector("#admin .login-form"),
      intro: "Aqui você insere os dados de login do Administrador.",
    },
    {
      element: document.querySelector("#admin .btn-success"),
      intro: "Clique aqui para entrar como Administrador.",
    }
  ];

  const tutorial = introJs();
  tutorial.setOptions({ steps });

  tutorial.onbeforechange(function () {
    // Se estiver indo para o passo 5 (index 5), que é o login do admin
    if (this._currentStep === 5) {
      const adminTab = document.getElementById('admin-tab');
      if (adminTab) {
        adminTab.click();
      }
    }
  });

  tutorial.start();
}
