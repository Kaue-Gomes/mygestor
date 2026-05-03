// tarefasManager.js

class TarefasManager {
    constructor() {
        this.container = document.getElementById('tarefas-container');
        this.init();
    }

    init() {
        if (!this.container) return;
        this.carregarTarefas();
        this.setupHeaderAndButtons();
    }

    carregarTarefas() {
        fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/tarefas.php')
            .then(res => res.json())
            .then(tarefas => {
                if (!this.container) return;
                this.container.innerHTML = '';
                const hoje = new Date();
                hoje.setHours(0, 0, 0, 0);
                tarefas.forEach(tarefa => {
                    const [ano, mes, dia] = tarefa.data.split('-').map(Number);
                    const dataTarefa = new Date(ano, mes - 1, dia);
                    dataTarefa.setHours(0, 0, 0, 0);
                    const diffDias = Math.floor((dataTarefa - hoje) / (1000 * 60 * 60 * 24));
                    let badgeTexto = '';
                    if (tarefa.status === 'concluido') badgeTexto = 'Concluído';
                    else if (diffDias === 0) badgeTexto = 'Hoje';
                    else if (diffDias === 1) badgeTexto = 'Amanhã';
                    else if (diffDias > 1 && diffDias <= 7) badgeTexto = 'Esta semana';
                    else badgeTexto = dataTarefa.toLocaleDateString('pt-BR');
                    const checked = tarefa.status === 'concluido' ? 'checked' : '';
                    const labelClass = tarefa.status === 'concluido' ? 'text-decoration-line-through text-muted' : '';
                    const badgeCor = tarefa.status === 'concluido'
                        ? 'bg-success'
                        : (diffDias === 0 ? 'bg-danger' : 'bg-warning');
                    this.container.innerHTML += `
                        <div class="d-flex align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="task${tarefa.id}" ${checked} data-id="${tarefa.id}">
                            </div>
                            <label class="form-check-label ms-2 ${labelClass}" for="task${tarefa.id}">${tarefa.nome_tarefa}</label>
                            <span class="badge ${badgeCor} ms-auto">${badgeTexto}</span>
                        </div>
                    `;
                });
                this.setupCheckboxEvents();
            });
    }

    setupCheckboxEvents() {
        document.querySelectorAll('.form-check-input').forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                const id = e.target.dataset.id;
                const concluido = e.target.checked;
                if (concluido) {
                    Swal.fire({
                        title: 'Confirmar conclusão?',
                        text: 'Deseja marcar esta tarefa como concluída?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sim, concluir',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/atualizar_tarefas.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ id, status: 'concluido' })
                            }).then(() => {
                                Swal.fire('Tarefa concluída!', '', 'success');
                                this.carregarTarefas();
                            });
                        } else {
                            e.target.checked = false;
                        }
                    });
                } else {
                    fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/atualizar_tarefas.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id, status: 'pendente' })
                    }).then(() => this.carregarTarefas());
                }
            });
        });
    }

    setupHeaderAndButtons() {
        const card = this.container.closest('.card');
        if (!card) return;
        let cardHeader = card.querySelector('.card-header');
        if (!cardHeader) {
            cardHeader = document.createElement('div');
            cardHeader.className = 'card-header bg-transparent border-0 d-flex justify-content-between align-items-center';
            cardHeader.innerHTML = `<h6 class="mb-0">Tarefas</h6>`;
            card.insertBefore(cardHeader, this.container);
        }
        let toggleButton = cardHeader.querySelector('.toggle-tarefas');
        if (!toggleButton) {
            toggleButton = document.createElement('button');
            toggleButton.className = 'btn btn-sm btn-primary toggle-tarefas';
            toggleButton.type = 'button';
            toggleButton.innerHTML = '<i class="fas fa-plus"></i>';
            cardHeader.appendChild(toggleButton);
        }
        const botoesContainer = document.createElement('div');
        botoesContainer.className = 'dropdown-buttons d-flex flex-wrap gap-3 justify-content-end px-3 pb-2';
        botoesContainer.style.cssText = `max-height: 0; transition: max-height 0.4s ease, opacity 0.4s ease; overflow: hidden; opacity: 0; border-radius: 0 0 0.375rem 0.375rem;`;
        botoesContainer.innerHTML = `
            <button id="btn-excluir-todas" type="button" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-trash"></i> <span>Excluir todas</span>
            </button>
            <button id="btn-excluir-uma" type="button" class="btn btn-outline-warning btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-x-circle"></i> <span>Excluir por nome</span>
            </button>
        `;
        cardHeader.insertAdjacentElement('afterend', botoesContainer);
        toggleButton.addEventListener('click', () => {
            const isOpen = parseFloat(botoesContainer.style.maxHeight) > 0;
            if (isOpen) {
                botoesContainer.style.maxHeight = '0';
                botoesContainer.style.opacity = '0';
                toggleButton.innerHTML = '<i class="fas fa-plus"></i>';
            } else {
                botoesContainer.style.maxHeight = botoesContainer.scrollHeight + 'px';
                botoesContainer.style.opacity = '1';
                toggleButton.innerHTML = '<i class="fas fa-minus"></i>';
            }
        });
        document.getElementById('btn-excluir-todas').addEventListener('click', () => {
            Swal.fire({
                title: 'Tem certeza?',
                text: "Todas as tarefas serão apagadas!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim, excluir tudo',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/excluir_tarefas.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ excluir_todas: true })
                    }).then(res => res.json())
                      .then(() => {
                        Swal.fire('Todas as tarefas foram excluídas!', '', 'success');
                        this.carregarTarefas();
                      });
                }
            });
        });
        document.getElementById('btn-excluir-uma').addEventListener('click', async () => {
            const { value: nome } = await Swal.fire({
                title: 'Excluir tarefa por nome',
                input: 'text',
                inputLabel: 'Digite o nome exato da tarefa',
                inputPlaceholder: 'ex: Reunião com cliente',
                showCancelButton: true,
                inputValidator: (value) => {
                    if (!value) return 'Digite o nome da tarefa!';
                }
            });
            if (nome) {
                fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/excluir_tarefas.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nome_tarefa: nome })
                }).then(res => res.json())
                  .then(() => {
                    Swal.fire('Tarefa excluída com sucesso!', '', 'success');
                    this.carregarTarefas();
                  });
            }
        });
    }
}

export default TarefasManager; 
