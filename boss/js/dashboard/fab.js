// fab.js

function inicializarFAB() {
    const fab = document.createElement('div');
    fab.className = 'position-fixed bottom-0 end-0 p-3';
    fab.style.zIndex = '1000';
    fab.innerHTML = `
        <button class="btn btn-primary rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
            <i class="fas fa-plus"></i>
        </button>
    `;
    document.body.appendChild(fab);
    fab.querySelector('button').addEventListener('click', function () {
        const actionMenu = document.createElement('div');
        actionMenu.className = 'position-fixed bottom-0 end-0 p-3';
        actionMenu.style.zIndex = '1001';
        actionMenu.innerHTML = `
            <div class="card shadow-sm" style="width: 200px;">
                <div class="list-group list-group-flush">
                    <button class="list-group-item list-group-item-action d-flex align-items-center" id="btnNovaTarefa">
                        <i class="fas fa-tasks me-2 text-success"></i>
                        Nova Tarefa
                    </button>
                    <button class="list-group-item list-group-item-action d-flex align-items-center" id="btnNovoEvento">
                        <i class="fas fa-calendar-plus me-2 text-warning"></i>
                        Novo Evento
                    </button>
                    <button class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="fas fa-chart-line me-2 text-info"></i>
                        Novo Relatório
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(actionMenu);
        document.getElementById('btnNovoEvento').addEventListener('click', () => {
            const modal = new bootstrap.Modal(document.getElementById('modalNovoEvento'));
            modal.show();
        });
        setTimeout(() => {
            const btnNovaTarefa = document.getElementById('btnNovaTarefa');
            if (btnNovaTarefa) {
                btnNovaTarefa.addEventListener('click', () => {
                    const modal = new bootstrap.Modal(document.getElementById('modalNovaTarefa'));
                    modal.show();
                    if (document.body.contains(actionMenu)) {
                        document.body.removeChild(actionMenu);
                    }
                    document.removeEventListener('click', closeMenu);
                });
            }
        }, 50);
        function closeMenu(e) {
            const isFabButton = fab.contains(e.target);
            const isInsideMenu = actionMenu.contains(e.target);
            if (!isInsideMenu && !isFabButton) {
                if (document.body.contains(actionMenu)) {
                    document.body.removeChild(actionMenu);
                }
                document.removeEventListener('click', closeMenu);
            }
        }
        document.addEventListener('click', closeMenu);
    });
}

export default inicializarFAB; 
