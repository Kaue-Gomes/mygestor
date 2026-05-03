let vehiclesData = [];
let currentEditingId = null;

async function carregarVeiculosDoBanco() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/veiculos/get_veiculos.php');
        const result = await response.json();

        if (result.success) {
            vehiclesData = result.data;
            renderVehicleCards();
            renderVehicleTable();
        } else {
            console.error(result.message);
            Swal.fire('Erro', 'Não foi possível carregar os veículos do banco.', 'error');
        }
    } catch (error) {
        console.error(error);
        Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
    }
}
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
// Chama automaticamente ao carregar
document.addEventListener('DOMContentLoaded', function() {
    carregarVeiculosDoBanco();
    
    // Adicionar evento para o botão de editar no modal de detalhes
    document.getElementById('btnEditFromDetails').addEventListener('click', function() {
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalVehicleDetails'));
        if (modal) {
            modal.hide();
        }
        // O veículo atual será passado pela função viewVehicleDetails
        if (window.currentVehicleForEdit) {
            openEditModal(window.currentVehicleForEdit);
        }
    });
});

function renderVehicleCards() {
    const container = document.getElementById('vehiclesGrid');
    container.innerHTML = '';

    vehiclesData.forEach(vehicle => {
        const statusClass = vehicle.status === 'DISPONIVEL' ? 'status-disponivel' :
            vehicle.status === 'VENDIDO' ? 'status-vendido' : 'status-reservado';

        const statusText = vehicle.status === 'DISPONIVEL' ? 'Disponível' :
            vehicle.status === 'VENDIDO' ? 'Vendido' : 'Reservado';

        const card = `
            <div class="col-lg-4 col-md-6">
                <div class="vehicle-card">
                    <div class="vehicle-image">
                        ${vehicle.foto 
                            ? `<img src="${vehicle.foto}" alt="${vehicle.modelo}" class="img-fluid rounded">` 
                            : `<i class="fas fa-car" style="font-size: 4rem;"></i>`}
                    </div>

                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="card-title mb-0 fw-bold">${vehicle.marca} ${vehicle.modelo}</h6>
                        </div>
                        
                        <div class="vehicle-specs mb-3">
                            <div class="spec-item">
                                <i class="fas fa-calendar"></i>
                                <span>${vehicle.ano} • ${vehicle.cor}</span>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-gas-pump"></i>
                                <span>${vehicle.combustivel} • ${vehicle.tipo || '-'}</span>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-road"></i>
                                <span>${Number(vehicle.quilometragem || 0).toLocaleString()} km</span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price-tag">
                                R$ ${Number(vehicle.preco_compra || 0).toLocaleString('pt-BR')}
                            </div>
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-outline-primary" onclick="viewVehicleDetails(${vehicle.id})" title="Ver Detalhes">
                                    <i class="fas fa-eye"></i>
                                </button>
                                                        <button class="btn btn-sm btn-outline-warning" onclick="openEditModalFromCard(${vehicle.id})" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteVehicle(${vehicle.id})" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.innerHTML += card;
    });
}

function renderVehicleTable() {
    const tbody = document.getElementById('vehiclesTableBody');
    tbody.innerHTML = '';

    vehiclesData.forEach(vehicle => {
        const statusClass = vehicle.status === 'DISPONIVEL' ? 'status-disponivel' :
            vehicle.status === 'VENDIDO' ? 'status-vendido' : 'status-reservado';

        const statusText = vehicle.status === 'DISPONIVEL' ? 'Disponível' :
            vehicle.status === 'VENDIDO' ? 'Vendido' : 'Reservado';

        const fotoHTML = vehicle.foto
            ? `<img src="${vehicle.foto}" alt="Foto do veículo" class="img-thumbnail" style="width: 80px; height: auto;">`
            : `<span class="text-muted">Sem foto</span>`;

        const row = `
            <tr>
                <td>${fotoHTML}</td>
                <td>
                    <div>
                        <strong>${vehicle.marca} ${vehicle.modelo}</strong><br>
                        <small class="text-muted">${vehicle.categoria} • ${vehicle.cor}</small>
                    </div>
                </td>
                <td>${vehicle.ano}</td>
                <td>${vehicle.combustivel}</td>
                <td>${Number(vehicle.quilometragem || 0).toLocaleString()} km</td>
                <td><strong>R$ ${Number(vehicle.preco_compra || 0).toLocaleString('pt-BR')}</strong></td>
                <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-primary" onclick="viewVehicleDetails(${vehicle.id})" title="Ver Detalhes">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-warning" onclick="openEditModalFromCard(${vehicle.id})" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteVehicle(${vehicle.id})" title="Excluir">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

function viewVehicleDetails(id) {
    const vehicle = vehiclesData.find(v => v.id == id);
    if (!vehicle) return;
    
    // Armazenar veículo atual para edição
    window.currentVehicleForEdit = vehicle;

    const statusClass = vehicle.status === 'DISPONIVEL' ? 'status-disponivel' :
        vehicle.status === 'VENDIDO' ? 'status-vendido' : 'status-reservado';

    const statusText = vehicle.status === 'DISPONIVEL' ? 'Disponível' :
        vehicle.status === 'VENDIDO' ? 'Vendido' : 'Reservado';

    let pagamentoHTML = '';

    if (vehicle.status === 'VENDIDO') {
        if (vehicle.pix == 1) {
            pagamentoHTML = `
                <p><strong>Forma de Pagamento:</strong> PIX</p>
                <p><strong>Valor:</strong> R$ ${Number(vehicle.preco_venda || 0).toLocaleString('pt-BR')}</p>
            `;
        } else if (vehicle.dinheiro == 1) {
            pagamentoHTML = `
                <p><strong>Forma de Pagamento:</strong> Dinheiro</p>
                <p><strong>Valor:</strong> R$ ${Number(vehicle.preco_venda || 0).toLocaleString('pt-BR')}</p>
            `;
        } else if (vehicle.id_cartao) {
            pagamentoHTML = `
                <p><strong>Forma de Pagamento:</strong> Cartão</p>
                <p><strong>Valor Total:</strong> R$ ${Number(vehicle.cartao_valor_total).toLocaleString('pt-BR')}</p>
                <p><strong>Parcelas:</strong> ${vehicle.cartao_qtd_parcelas}x de R$ ${Number(vehicle.cartao_valor_parcelas).toLocaleString('pt-BR')}</p>
            `;
        } else if (vehicle.id_financiamento) {
            pagamentoHTML = `
                <p><strong>Forma de Pagamento:</strong> Financiamento</p>
                <p><strong>Valor Total:</strong> R$ ${Number(vehicle.financiamento_valor_total).toLocaleString('pt-BR')}</p>
                <p><strong>Parcelas:</strong> ${vehicle.financiamento_qtd_parcelas}x de R$ ${Number(vehicle.financiamento_valor_parcelas).toLocaleString('pt-BR')}</p>
                <p><strong>Banco:</strong> ${vehicle.financiamento_banco || '-'}</p>
            `;
        } else {
            pagamentoHTML = '<p><strong>Forma de Pagamento:</strong> Não informado</p>';
        }
    }

    const content = `
        <div class="row">
            <div class="col-md-6">
                <div class="vehicle-image mb-4" style="height: 250px; border-radius: 12px;">
                    ${vehicle.foto ? `<img src="${vehicle.foto}" class="img-fluid rounded" style="height: 100%; object-fit: cover;">` : `<i class="fas fa-car" style="font-size: 4rem;"></i>`}
                </div>
            </div>
            <div class="col-md-6">
                <h4 class="fw-bold text-primary mb-3">${vehicle.marca} ${vehicle.modelo}</h4>
                <div class="mb-3">
                    <span class="status-badge ${statusClass} fs-6">${statusText}</span>
                </div>
                <div class="price-tag fs-4 mb-3" style="display: inline-block;">
                    R$ ${Number(vehicle.preco_compra).toLocaleString('pt-BR')}
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <h6 class="text-primary fw-bold mb-3"><i class="fas fa-info-circle me-2"></i>Informações</h6>
                <div class="vehicle-specs">
                    <p><strong>Marca:</strong> ${vehicle.marca}</p>
                    <p><strong>Modelo:</strong> ${vehicle.modelo}</p>
                    <p><strong>Ano:</strong> ${vehicle.ano}</p>
                    <p><strong>Cor:</strong> ${vehicle.cor}</p>
                    <p><strong>Categoria:</strong> ${vehicle.categoria}</p>
                    <p><strong>Combustível:</strong> ${vehicle.combustivel}</p>
                    <p><strong>Tipo:</strong> ${vehicle.tipo || '-'}</p>
                    <p><strong>Placa:</strong> ${vehicle.placa || '-'}</p>
                    <p><strong>KM:</strong> ${Number(vehicle.quilometragem || 0).toLocaleString()} km</p>
                </div>
            </div>

            <div class="col-md-6">
                ${vehicle.status === 'VENDIDO' ? `
                    <h6 class="text-primary fw-bold mb-3"><i class="fas fa-credit-card me-2"></i>Pagamento</h6>
                    <div class="vehicle-specs">
                        ${pagamentoHTML}
                    </div>
                ` : ''}
                <h6 class="text-primary fw-bold mb-3 mt-4"><i class="fas fa-sticky-note me-2"></i>Observações</h6>
                <div class="vehicle-specs">
                    <p>${vehicle.observacoes || 'Nenhuma observação adicional.'}</p>
                </div>
            </div>
        </div>
    `;

    document.getElementById('vehicleDetailsContent').innerHTML = content;
    const modal = new bootstrap.Modal(document.getElementById('modalVehicleDetails'));
    document.getElementById('btnEditFromDetails').onclick = () => openEditFromDetails(vehicle.id);

    modal.show();
}

function openEditFromDetails(id) {
    const vehicle = vehiclesData.find(v => v.id === id);
    if (!vehicle) {
        Swal.fire('Erro', 'Veículo não encontrado.', 'error');
        return;
    }
    
    // Fechar modal de detalhes
    const modalDetails = bootstrap.Modal.getInstance(document.getElementById('modalVehicleDetails'));
    if (modalDetails) {
        modalDetails.hide();
    }
    
    // Abrir modal de edição
    openEditModal(vehicle);
}

function openEditModalFromCard(id) {
    const vehicle = vehiclesData.find(v => v.id == id);
    if (vehicle) {
        openEditModal(vehicle);
    } else {
        console.error('Veículo não encontrado para ID:', id);
        Swal.fire('Erro', 'Veículo não encontrado', 'error');
    }
}

function openEditModal(vehicle) {
    currentEditingId = vehicle.id;
    
    // Preencher formulário com dados do veículo
    document.getElementById('editMarca').value = vehicle.marca || '';
    document.getElementById('editModelo').value = vehicle.modelo || '';
    document.getElementById('editAno').value = vehicle.ano || '';
    document.getElementById('editCor').value = vehicle.cor || '';
    document.getElementById('editCombustivel').value = vehicle.combustivel || '';
    document.getElementById('editKm').value = vehicle.quilometragem || '';
    document.getElementById('editPlaca').value = vehicle.placa || '';
    document.getElementById('editValorCompra').value = vehicle.preco_compra || '';
    document.getElementById('editValorVenda').value = vehicle.preco_venda || '';
    document.getElementById('editTipo').value = vehicle.tipo || '';
    document.getElementById('editStatus').value = vehicle.status || '';
    
    // Mostrar foto atual se existir
    const fotoPreview = document.getElementById('editFotoPreview');
    if (vehicle.foto && vehicle.foto.trim() !== '') {
        fotoPreview.innerHTML = `
            <img src="${vehicle.foto}" alt="Foto atual" class="img-fluid rounded" style="max-height: 150px;" onerror="this.src='../../assets/img/sem-foto.jpg'">
            <small class="text-muted d-block mt-2">Foto atual do veículo</small>
        `;
    } else {
        fotoPreview.innerHTML = '<small class="text-muted">Nenhuma foto disponível</small>';
    }
    
    // Abrir modal
    const editModal = new bootstrap.Modal(document.getElementById('modalEditVehicle'));
    editModal.show();
}

async function saveVehicleEdit() {
    try {
        const formData = new FormData();
        formData.append('id', currentEditingId);
        formData.append('marca', document.getElementById('editMarca').value);
        formData.append('modelo', document.getElementById('editModelo').value);
        formData.append('ano', document.getElementById('editAno').value);
        formData.append('cor', document.getElementById('editCor').value);
        formData.append('combustivel', document.getElementById('editCombustivel').value);
        formData.append('km', document.getElementById('editKm').value);
        formData.append('placa', document.getElementById('editPlaca').value);
        formData.append('valor_compra', document.getElementById('editValorCompra').value);
        formData.append('valor_venda', document.getElementById('editValorVenda').value);
        formData.append('tipo', document.getElementById('editTipo').value);
        formData.append('status', document.getElementById('editStatus').value);
        
        // Adicionar nova foto se selecionada
        const novaFoto = document.getElementById('editNovaFoto').files[0];
        if (novaFoto) {
            formData.append('nova_foto', novaFoto);
        }
        
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/veiculos/editar_veiculo.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: 'Veículo atualizado com sucesso!',
                timer: 2000,
                showConfirmButton: false
            });
            
            // Fechar modal
            const editModal = bootstrap.Modal.getInstance(document.getElementById('modalEditVehicle'));
            if (editModal) {
                editModal.hide();
            }
            
            // Recarregar dados
            await carregarVeiculosDoBanco();
            
        } else {
            throw new Error(result.message || 'Erro ao atualizar veículo');
        }
        
    } catch (error) {
        console.error('Erro ao salvar edição:', error);
        Swal.fire('Erro', error.message || 'Erro ao atualizar veículo', 'error');
    }
}


function selectPayment(type) {
    document.querySelectorAll('.payment-option').forEach(option => {
        option.classList.remove('selected');
    });

    document.querySelectorAll('.payment-details').forEach(detail => {
        detail.classList.remove('show');
    });

    const radio = document.getElementById('pagamento_' + type);
    const option = radio?.closest('.payment-option');

    if (radio) radio.checked = true;
    if (option) option.classList.add('selected');

    if (type === 'cartao') {
        document.getElementById('cartao_details')?.classList.add('show');
    } else if (type === 'financiamento') {
        document.getElementById('financiamento_details')?.classList.add('show');
    }
}

function deleteVehicle(id) {
    const vehicle = vehiclesData.find(v => v.id == id);
    if (!vehicle) return;

    Swal.fire({
        title: 'Confirmar Exclusão',
        text: `Tem certeza que deseja excluir o veículo ${vehicle.marca} ${vehicle.modelo}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('https://mygestorexample.codesky.com.br/back/administrador/veiculos/delete_vehicle.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}`
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        vehiclesData = vehiclesData.filter(v => v.id !== id);
                        renderVehicleCards();
                        renderVehicleTable();
                        updateStats();

                        Swal.fire('Excluído!', data.message, 'success');
                    } else {
                        Swal.fire('Erro!', data.message, 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Erro!', 'Erro na requisição para excluir o veículo.', 'error');
                });
        }
    });
}

function updateStats() {
    fetch('https://mygestorexample.codesky.com.br/back/administrador/veiculos/get_status_veiculos.php')
        .then(response => response.json())
        .then(data => {
            if (data.erro) {
                console.error(data.erro);
                return;
            }

            // Atualiza os dados no HTML
            document.getElementById('total-veiculos').textContent = data.total;
            document.getElementById('veiculos-disponiveis').textContent = data.disponiveis;
            document.getElementById('veiculos-vendidos').textContent = data.vendidos;
            document.getElementById('valor-medio').textContent = 
              `R$ ${Number(data.valor_medio).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`;
        })
        .catch(error => console.error('Erro ao buscar estatísticas:', error));
}

// Chama ao carregar a página
document.addEventListener('DOMContentLoaded', updateStats);

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Máscara para placa
    const placaInput = document.getElementById('placa');
    if (placaInput) {
        placaInput.addEventListener('input', function() {
            let value = this.value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
            if (value.length > 3) {
                value = value.slice(0, 3) + '-' + value.slice(3, 7);
            }
            this.value = value;
        });
    }

    // Máscara monetária básica
    document.querySelectorAll('input[step="0.01"]').forEach(input => {
        input.addEventListener('input', function() {
            let value = this.value;
            if (value) {
                value = value.replace(/[^\d.,]/g, '');
                this.value = value;
            }
        });
    });

    // Funções de cálculo
    function calcularParcelaCartao() {
        const total = parseFloat(document.getElementById('cartao_valor_total')?.value) || 0;
        const parcelas = parseInt(document.getElementById('cartao_qtd_parcelas')?.value) || 1;

        if (total > 0 && parcelas > 0) {
            document.getElementById('cartao_valor_parcelas').value = (total / parcelas).toFixed(2);
        }
    }

    function calcularParcelaFinanciamento() {
        const total = parseFloat(document.getElementById('financiamento_valor_total')?.value) || 0;
        const parcelas = parseInt(document.getElementById('financiamento_qtd_parcelas')?.value) || 1;

        if (total > 0 && parcelas > 0) {
            document.getElementById('financiamento_valor_parcelas').value = (total / parcelas).toFixed(2);
        }
    }

    // Verifica e aplica os listeners
    const cartaoValorTotal = document.getElementById('cartao_valor_total');
    const cartaoQtdParcelas = document.getElementById('cartao_qtd_parcelas');
    const financiamentoValorTotal = document.getElementById('financiamento_valor_total');
    const financiamentoQtdParcelas = document.getElementById('financiamento_qtd_parcelas');

    if (cartaoValorTotal) cartaoValorTotal.addEventListener('input', calcularParcelaCartao);
    if (cartaoQtdParcelas) cartaoQtdParcelas.addEventListener('input', calcularParcelaCartao);
    if (financiamentoValorTotal) financiamentoValorTotal.addEventListener('input', calcularParcelaFinanciamento);
    if (financiamentoQtdParcelas) financiamentoQtdParcelas.addEventListener('input', calcularParcelaFinanciamento);


    // Pesquisa em tempo real
    document.getElementById('searchVehicles').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        filterVehicles(searchTerm);
    });

    document.getElementById('searchVehiclesList').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        filterTableRows(searchTerm);
    });


    // Toggle sidebar
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('content').classList.toggle('shifted');
    });

    document.getElementById('mobileToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('show');
    });

    // Theme toggle
    document.getElementById('themeToggle').addEventListener('click', function() {
        document.body.classList.toggle('dark-theme');
        const icon = this.querySelector('i');
        icon.classList.toggle('fa-moon');
        icon.classList.toggle('fa-sun');
    });
});

// Função para filtrar veículos
function filterVehicles(searchTerm) {
    const cards = document.querySelectorAll('#vehiclesGrid .col-lg-4');
    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Função para filtrar linhas da tabela
function filterTableRows(searchTerm) {
    const rows = document.querySelectorAll('#vehiclesTableBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Função para filtrar por status
function filterByStatus(status) {
    const filteredData = status ? vehiclesData.filter(v => v.status === status) : vehiclesData;
    renderFilteredVehicles(filteredData);
}

// Função para renderizar veículos filtrados
function renderFilteredVehicles(data) {
    const container = document.getElementById('vehiclesGrid');
    container.innerHTML = '';

    data.forEach(vehicle => {
        const statusClass = vehicle.status === 'DISPONIVEL' ? 'status-disponivel' :
            vehicle.status === 'VENDIDO' ? 'status-vendido' : 'status-reservado';

        const statusText = vehicle.status === 'DISPONIVEL' ? 'Disponível' :
            vehicle.status === 'VENDIDO' ? 'Vendido' : 'Reservado';

        const card = `
            <div class="col-lg-4 col-md-6">
                <div class="vehicle-card">
                    <div class="vehicle-image">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="card-title mb-0 fw-bold">${vehicle.marca} ${vehicle.modelo}</h6>
                        </div>
                        
                        <div class="vehicle-specs mb-3">
                            <div class="spec-item">
                                <i class="fas fa-calendar"></i>
                                <span>${vehicle.ano} • ${vehicle.cor}</span>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-gas-pump"></i>
                                <span>${vehicle.combustivel}</span>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-road"></i>
                                <span>${Number(vehicle.quilometragem || 0).toLocaleString()} km</span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price-tag">
                                R$ ${Number(vehicle.preco_compra || 0).toLocaleString('pt-BR')}
                            </div>
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-outline-primary" onclick="viewVehicleDetails(${vehicle.id})" title="Ver Detalhes">
                                    <i class="fas fa-eye"></i>
                                </button>
                               
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteVehicle(${vehicle.id})" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.innerHTML += card;
    });
}

// Função para ordenar veículos
function sortVehicles(sortBy) {
    let sortedData = [...vehiclesData];
    
    switch(sortBy) {
        case 'newest':
            sortedData.sort((a, b) => b.ano - a.ano);
            break;
        case 'oldest':
            sortedData.sort((a, b) => a.ano - b.ano);
            break;
        case 'price-low':
            sortedData.sort((a, b) => (a.preco_compra || 0) - (b.preco_compra || 0));
            break;
        case 'price-high':
            sortedData.sort((a, b) => (b.preco_compra || 0) - (a.preco_compra || 0));
            break;
        case 'brand':
            sortedData.sort((a, b) => a.marca.localeCompare(b.marca));
            break;
    }
    
    renderFilteredVehicles(sortedData);
}

// Função para selecionar forma de pagamento
function selectPayment(tipo) {
    // esconde todos os blocos detalhados
    document.querySelectorAll('.payment-details').forEach(el => el.style.display = 'none');
    // mostra o bloco correspondente, se houver
    if (tipo === 'cartao') {
        document.getElementById('cartao_details').style.display = 'block';
    } else if (tipo === 'financiamento') {
        document.getElementById('financiamento_details').style.display = 'block';
    }
}

// inicia escondendo detalhes
document.addEventListener('DOMContentLoaded', () => {
    selectPayment();   // nenhum selecionado
});
