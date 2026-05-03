document.addEventListener('DOMContentLoaded', function () {
    // ================== Theme Toggle ==================
    const themeToggle = document.getElementById('themeToggle');
    themeToggle?.addEventListener('click', function () {
        document.body.classList.toggle('dark-theme');
        const icon = this.querySelector('i');
        icon?.classList.toggle('fa-moon');
        icon?.classList.toggle('fa-sun');
    });

    // ================== Logout ==================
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
                fetch('../../back/logout.php', {
                    method: 'POST',
                    credentials: 'same-origin'
                }).then(() => {
                    localStorage.clear();
                    sessionStorage.clear();
                    document.cookie.split(";").forEach(cookie => {
                        const [name] = cookie.split("=");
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

    // ================== Animações ==================
    const elements = document.querySelectorAll('.stats-card, .card');
    elements.forEach((el, index) => {
        setTimeout(() => {
            el.classList.add('animated', 'fadeIn');
        }, index * 100);
    });

    // ================== Variáveis Globais ==================
    let filtroAtual = 'mes';
    let ultimaAtualizacao = null;

    // ================== Funções de Formatação ==================
    function formatarData(data) {
        const d = new Date(data);
        return isNaN(d.getTime()) ? 'Data inválida' : d.toLocaleDateString('pt-BR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    }

    function formatarValor(valor) {
        return parseFloat(valor || 0).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // ================== API - Carregar Dados de Análises ==================
    async function carregarDadosAnalises(filtro = 'mes') {
        const url = `https://mygestorexample.codesky.com.br/back/administrador/dashboard/get_analises_vendas.php?filtro=${filtro}`;
        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error(`Erro HTTP: ${response.status}`);
            const data = await response.json();

            const resumo = data.resumo || {};
            document.getElementById('total-vendas').innerText = resumo.total_vendas ?? 0;
            document.getElementById('receita-gerada').innerText = 'R$ ' + (resumo.receita_total ?? '0,00');
            document.getElementById('meta-percentage').innerText = (resumo.porcentagem_meta_vendas ?? 0) + '%';
            document.getElementById('meta-detalhe').innerText = `${resumo.total_vendas ?? 0} de ${resumo.meta_vendas ?? 0} vendas`;
            document.getElementById('percentual-vendas').innerText = (resumo.porcentagem_meta_vendas ?? 0) + '%';
            document.getElementById('percentual-receita').innerText = (resumo.porcentagem_meta_receita ?? 0) + '%';
        } catch (error) {
            console.error('Erro ao carregar dados:', error);
        }
    }

    // ================== API - Carregar Vendas ==================
    async function carregarVendas(filtro = 'mes', forcarAtualizacao = false, termoBusca = '') {
        const url = `https://mygestorexample.codesky.com.br/back/administrador/dashboard/detalhes_vendas.php?filtro=${filtro}`;
        const searchTerm = termoBusca.toLowerCase();

        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error(`Erro HTTP: ${response.status}`);
            const data = await response.json();

            if (!forcarAtualizacao && JSON.stringify(data.data) === JSON.stringify(ultimaAtualizacao)) {
                return;
            }

            ultimaAtualizacao = data.data;

            const tbody = document.querySelector('#vendas-view tbody');
            if (!tbody) return;

            tbody.innerHTML = '';

            if (!data.data || data.data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="text-center">Nenhuma venda encontrada.</td></tr>`;
                return;
            }

            let visibleCount = 0;

            const vendasOrdenadas = [...data.data].sort((a, b) => {
                return new Date(b.data_venda) - new Date(a.data_venda);
            });

            vendasOrdenadas.forEach(venda => {
                const nomeCliente = (venda.cliente_nome || '').toLowerCase();
                const modeloVeiculo = (venda.veiculo_modelo || '').toLowerCase();

                if (searchTerm === '' || nomeCliente.includes(searchTerm) || modeloVeiculo.includes(searchTerm)) {
                    const statusClass =
                        venda.status === 'Concluída' ? 'status-concluida' :
                        venda.status === 'Em Andamento' ? 'status-andamento' :
                        'status-pendente';

                    const tr = document.createElement('tr');
                    tr.classList.add('sale-row');
                    tr.setAttribute('data-search', `${venda.cliente_nome} ${venda.veiculo_modelo} ${venda.status} ${formatarData(venda.data_venda)}`.toLowerCase());

                    tr.innerHTML = `
                        <td>${formatarData(venda.data_venda)}</td>
                        <td>
                            <div>
                                <strong>${venda.cliente_nome || 'Cliente não informado'}</strong><br>
                                <small class="text-muted">${venda.cliente_email || '-'}</small>
                            </div>
                        </td>
                        <td>
                            <strong>${venda.veiculo_modelo || 'Veículo não informado'}</strong><br>
                            <small class="text-muted">${venda.veiculo_categoria || '-'} • ${venda.veiculo_combustivel || '-'}</small>
                        </td>
                        <td><strong>R$ ${formatarValor(venda.valor)}</strong></td>
                        <td><span class="status-badge ${statusClass}">${venda.status || 'Status não informado'}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary btn-ver-detalhes" data-venda-id="${venda.id}">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                    visibleCount++;
                }
            });

            if (visibleCount === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="text-center">Nenhuma venda encontrada com esse filtro.</td></tr>`;
            }

            // Eventos dos botões de detalhes
            document.querySelectorAll('.btn-ver-detalhes').forEach(btn => {
                btn.addEventListener('click', function() {
                    const vendaId = this.getAttribute('data-venda-id');
                    mostrarDetalhesVenda(vendaId);
                });
            });

        } catch (error) {
            console.error('Erro ao carregar vendas:', error);
        }
    }

    // ================== Event Listener para Pesquisa (Nome ou Modelo) ==================
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');

    function aplicarFiltroNomeOuModelo() {
        carregarVendas(filtroAtual, true, searchInput.value.trim());
    }

    if (searchButton) {
        searchButton.addEventListener('click', aplicarFiltroNomeOuModelo);
    }

    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                aplicarFiltroNomeOuModelo();
            }
        });

        searchInput.addEventListener('input', function() {
            if (this.value.trim() === '') {
                carregarVendas(filtroAtual, true);
            }
        });
    }

    // ================== Filtro por período ==================
    const select = document.querySelector('.form-select');
    select?.addEventListener('change', function () {
        const valor = this.value.trim().toLowerCase();

        if (['últimos 3 meses', 'ultimos 3 meses'].includes(valor)) {
            filtroAtual = '3meses';
        } else if (valor === 'este ano') {
            filtroAtual = 'ano';
        } else {
            filtroAtual = 'mes';
        }

        carregarDadosAnalises(filtroAtual);
        carregarVendas(filtroAtual, true);
    });

    // ================== Inicializar ==================
    carregarDadosAnalises();
    carregarVendas();

    // ================== Atualização automática ==================
    setInterval(() => {
        carregarVendas(filtroAtual);
    }, 15000);

    // ================== Event Listener para novas vendas ==================
    document.addEventListener('vendaAdicionada', () => {
        carregarVendas(filtroAtual, true);
        carregarDadosAnalises(filtroAtual);
    });
});
