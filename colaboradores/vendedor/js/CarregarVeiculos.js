function criarCardVeiculo(veiculo) {
    const {
        id, modelo, tipo, ano, valor_compra,valor_venda,
        km,placa, cor, combustivel, status, foto, marca
    } = veiculo;

    const precoNumerico = parseFloat(valor_venda || 0);
    // Usar diretamente o valor do banco de dados sem manipulação de caminho
    const imagemSrc = foto && foto.trim() !== '' ? foto : '../../assets/img/sem-foto.jpg';

    const card = document.createElement('div');
    card.className = 'col-xl-3 col-lg-4 col-md-6 mb-4';

    card.innerHTML = `
        <div class="card h-100 shadow-sm border-0 rounded-lg overflow-hidden position-relative">
            ${status === 'Novo' ? '<span class="badge bg-success position-absolute top-0 start-0 m-2">Novo</span>' : ''}
            ${status === 'Destaque' ? '<span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">Destaque</span>' : ''}
            <img src="${imagemSrc}" class="card-img-top" alt="${modelo}" style="height: 160px; object-fit: cover;" onerror="this.src='../../assets/img/sem-foto.jpg'">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-1">${modelo}</h5>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">${marca} • ${ano}</span>
                    <span class="fw-bold text-primary">R$ ${precoNumerico.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</span>
                </div>
                <div class="vehicle-specs d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-light text-dark"><i class="fas fa-tachometer-alt me-1"></i>${km} km</span>
                    <span class="badge bg-light text-dark"><i class="fas fa-palette me-1"></i>${cor}</span>
                    <span class="badge bg-light text-dark"><i class="fas fa-gas-pump me-1"></i>${combustivel}</span>
                </div>
                <div class="d-grid gap-2">
                 <button class="btn btn-outline-primary btn-sm btn-detalhes" data-id="${id}">
  <i class="fas fa-info-circle me-1"></i>Detalhes
</button>

            <button class="btn btn-primary btn-sm btn-editar" data-id="${id}">
    <i class="fas fa-edit me-1"></i>Editar
</button>

                </div>
            </div>
        </div>
    `;

    return card;
}

function criarLinhaTabela(veiculo) {
    const {
        id, modelo, tipo, ano, valor_compra,valor_venda,
        km, cor, placa, combustivel, foto, marca
    } = veiculo;

    const precoNumerico = parseFloat(valor_venda || 0);
    // Usar diretamente o valor do banco de dados sem manipulação de caminho
    const imagemSrc = foto && foto.trim() !== '' ? foto : '../../assets/img/sem-foto.jpg';

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td style="width: 120px;">
            <img src="${imagemSrc}" alt="${modelo}" class="img-fluid rounded" style="max-height: 60px;" onerror="this.src='../../assets/img/sem-foto.jpg'">
        </td>
        <td>${modelo}</td>
        <td>${tipo}</td>
        <td>${ano}</td>
        <td>R$ ${precoNumerico.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}</td>
        <td>${km} km</td>
        <td>${cor}</td>
        <td>${placa}</td>
        <td>${combustivel}</td>
        <td>
            <button class="btn btn-outline-primary btn-sm btn-detalhes" data-id="${id}">
  <i class="fas fa-info-circle me-1"></i>Detalhes
</button>

<button class="btn btn-primary btn-sm btn-editar" data-id="${id}">
    <i class="fas fa-edit me-1"></i>Editar
</button>

        </td>
    `;

    return tr;
}

function carregarVeiculos() {
    fetch('https://mygestorexample.codesky.com.br/back/vendedor/carregarveiculos.php')
        .then(response => {
            if (!response.ok) throw new Error('Erro ao carregar os dados');
            return response.json();
        })
        .then(dados => {
            // Limpar containers
            const gridContainer = document.querySelector('#grid-container');
            const tableBody = document.querySelector('#table-body');
            
            if (gridContainer) gridContainer.innerHTML = '';
            if (tableBody) tableBody.innerHTML = '';

            const veiculos = dados.veiculo;
            if (!Array.isArray(veiculos)) {
                console.error('Erro: "veiculo" não é um array.', dados);
                // Mostrar mensagem de nenhum veículo em ambas as views
                if (gridContainer) gridContainer.innerHTML = '<p class="text-center">Nenhum veículo encontrado.</p>';
                if (!tableBody) {
                    const table = document.querySelector('#list-view table');
                    if (table) {
                        table.innerHTML = '<tr><td colspan="9" class="text-center">Nenhum veículo encontrado.</td></tr>';
                    }
                } else {
                    tableBody.innerHTML = '<tr><td colspan="9" class="text-center">Nenhum veículo encontrado.</td></tr>';
                }
                return;
            }

            // Atualizar estatísticas
            const estatisticas = dados.estatisticas || {};
            const totalEstoqueEl = document.getElementById('totalEstoque');
            const totalCarrosEl = document.getElementById('totalCarros');
            const totalMotosEl = document.getElementById('totalMotos');

            if (totalEstoqueEl) totalEstoqueEl.textContent = estatisticas.totalEstoque ?? '0';
            if (totalCarrosEl) totalCarrosEl.textContent = estatisticas.carros ?? '0';
            if (totalMotosEl) totalMotosEl.textContent = estatisticas.motos ?? '0';

            // Preencher grid
            if (gridContainer && veiculos.length > 0) {
                veiculos.forEach(veiculo => {
                    const card = criarCardVeiculo(veiculo);
                    gridContainer.appendChild(card);
                });
            } else if (gridContainer) {
                gridContainer.innerHTML = '<p class="text-center">Nenhum veículo encontrado.</p>';
            }

            // Preencher tabela
            if (tableBody && veiculos.length > 0) {
                veiculos.forEach(veiculo => {
                    const linha = criarLinhaTabela(veiculo);
                    tableBody.appendChild(linha);
                });
            } else if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="9" class="text-center">Nenhum veículo encontrado.</td></tr>';
            }
        })
        .catch(error => {
            console.error('Erro ao buscar os veículos:', error);
            // Mostrar mensagem de erro em ambas as views
            const gridContainer = document.querySelector('#grid-container');
            const tableBody = document.querySelector('#table-body');
            
            if (gridContainer) gridContainer.innerHTML = '<p class="text-center">Erro ao carregar veículos.</p>';
            
            if (!tableBody) {
                const table = document.querySelector('#list-view table');
                if (table) {
                    table.innerHTML = '<tr><td colspan="9" class="text-center">Erro ao carregar veículos.</td></tr>';
                }
            } else {
                tableBody.innerHTML = '<tr><td colspan="9" class="text-center">Erro ao carregar veículos.</td></tr>';
            }
        });
}

function carregarOpcoesFiltros() {
    fetch('../../back/vendedor/options_filters.php')
        .then(res => res.json())
        .then(data => {
            if (data.status !== 'success') return;

            const marcaSelect = document.getElementById('filtroMarca');
            const anoSelect = document.getElementById('filtroAno');

            if (marcaSelect) {
                marcaSelect.innerHTML = '<option value="">Marca</option>';
                data.marcas.forEach(marca => {
                    const option = document.createElement('option');
                    option.value = marca;
                    option.textContent = marca;
                    marcaSelect.appendChild(option);
                });
            }

            if (anoSelect) {
                anoSelect.innerHTML = '<option value="">Ano</option>';
                data.anos.forEach(ano => {
                    const option = document.createElement('option');
                    option.value = ano;
                    option.textContent = ano;
                    anoSelect.appendChild(option);
                });
            }
        })
        .catch(err => {
            console.error('Erro ao carregar opções de filtros:', err);
        });
}
function aplicarFiltros() {
    const modelo = document.getElementById('filtroModelo')?.value;
    const tipo = document.getElementById('filtroTipo')?.value;
    const marca = document.getElementById('filtroMarca')?.value;
    const ano = document.getElementById('filtroAno')?.value;

    const url = new URL('https://mygestorexample.codesky.com.br/back/vendedor/carregarveiculos.php', window.location.origin);
    if (modelo) url.searchParams.append('modelo', modelo);
    if (tipo) url.searchParams.append('tipo', tipo);
    if (marca) url.searchParams.append('marca', marca);
    if (ano) url.searchParams.append('ano', ano);

    fetch(url)
        .then(res => res.json())
        .then(dados => {
            const gridContainer = document.querySelector('#grid-container');
            const tableBody = document.querySelector('#table-body');

            if (gridContainer) gridContainer.innerHTML = '';
            if (tableBody) tableBody.innerHTML = '';

            const veiculos = dados.veiculo;
            if (!Array.isArray(veiculos)) {
                const msg = '<p class="text-center">Nenhum veículo encontrado.</p>';
                if (gridContainer) gridContainer.innerHTML = msg;
                if (!tableBody) {
                    const table = document.querySelector('#list-view table');
                    if (table) {
                        table.innerHTML = '<tr><td colspan="9" class="text-center">Nenhum veículo encontrado.</td></tr>';
                    }
                } else {
                    tableBody.innerHTML = '<tr><td colspan="9" class="text-center">Nenhum veículo encontrado.</td></tr>';
                }
                return;
            }

            // Atualizar estatísticas
            const estatisticas = dados.estatisticas || {};
            document.getElementById('totalEstoque').textContent = estatisticas.totalEstoque ?? '0';
            document.getElementById('totalCarros').textContent = estatisticas.carros ?? '0';
            document.getElementById('totalMotos').textContent = estatisticas.motos ?? '0';

            // Preencher grid
            if (gridContainer && veiculos.length > 0) {
                veiculos.forEach(veiculo => {
                    const card = criarCardVeiculo(veiculo);
                    gridContainer.appendChild(card);
                });
            }

            // Preencher tabela
            if (tableBody && veiculos.length > 0) {
                veiculos.forEach(veiculo => {
                    const linha = criarLinhaTabela(veiculo);
                    tableBody.appendChild(linha);
                });
            } else if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="9" class="text-center">Nenhum veículo encontrado.</td></tr>';
            }
        })
        .catch(error => {
            console.error('Erro ao aplicar filtros:', error);
            const gridContainer = document.querySelector('#grid-container');
            const tableBody = document.querySelector('#table-body');

            const msg = '<p class="text-center">Erro ao filtrar veículos.</p>';
            if (gridContainer) gridContainer.innerHTML = msg;

            const errRow = '<tr><td colspan="9" class="text-center">Erro ao filtrar veículos.</td></tr>';
            if (!tableBody) {
                const table = document.querySelector('#list-view table');
                if (table) table.innerHTML = errRow;
            } else {
                tableBody.innerHTML = errRow;
            }
        });
}

document.addEventListener('DOMContentLoaded', () => {
    carregarVeiculos();
    carregarOpcoesFiltros();
});

['filtroModelo', 'filtroTipo', 'filtroMarca', 'filtroAno'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', aplicarFiltros);
});

function criarEstruturaModalDetalhes() {
    if (document.getElementById('modalDetalhes')) return;

    const div = document.createElement('div');
    div.innerHTML = `
     <div class="modal fade" id="modalDetalhes" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-car me-2"></i>
                        Detalhes do Veículo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <div id="detalhesVeiculoContent">
                        
                        <!-- Seção Principal -->
                        <div class="section-title">
                            <i class="fas fa-info-circle"></i>
                            Informações Principais
                        </div>
                        
                        <div class="vehicle-details-grid">
                            <div class="detail-card">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-car"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Modelo</div>
                                        <div class="detail-value" id="detalhesModelo">Toyota Corolla</div>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-industry"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Marca</div>
                                        <div class="detail-value" id="detalhesMarca">Toyota</div>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Tipo</div>
                                        <div class="detail-value" id="detalhesTipo">Sedan</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="detail-card">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Ano</div>
                                        <div class="detail-value" id="detalhesAno">2022</div>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-dollar-sign"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Valor</div>
                                        <div class="detail-value" id="detalhesValor">R$ 85.000,00</div>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Valor venda</div>
                                        <div class="detail-value" id="detalhesValorVenda">R$</div>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-road"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Quilometragem</div>
                                        <div class="detail-value" id="detalhesKM">15.000 km</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Seção Especificações -->
                        <div class="section-title">
                            <i class="fas fa-cogs"></i>
                            Especificações Técnicas
                        </div>
                        
                        <div class="vehicle-details-grid">
                            <div class="detail-card">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-palette"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Cor</div>
                                        <div class="detail-value" id="detalhesCor">Prata</div>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Placa</div>
                                        <div class="detail-value" id="detalhesPlaca">ABC-1234</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="detail-card">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-gas-pump"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Combustível</div>
                                        <div class="detail-value" id="detalhesCombustivel">Flex</div>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Status</div>
                                        <div class="detail-value">
                                            <span class="status-badge status-disponivel" id="detalhesStatus">Disponível</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Seção Observações -->
                        <div class="observations-section" id="observationsSection">
                            <div class="section-title">
                                <i class="fas fa-sticky-note"></i>
                                Observações
                            </div>
                            <div class="detail-value" id="detalhesObservacoes">
                                Veículo em excelente estado de conservação, com revisões em dia e documentação completa.
                            </div>
                        </div>
                        
                        <!-- Seção Imagem -->
                        <div class="image-section">
                            <div class="section-title justify-content-center">
                                <i class="fas fa-camera"></i>
                                Foto do Veículo
                            </div>
                            <img id="detalhesImagem" 
                                 src="https://via.placeholder.com/600x400/667eea/ffffff?text=Foto+do+Veículo" 
                                 alt="Foto do veículo" 
                                 class="vehicle-image">
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    `;
    document.body.appendChild(div.firstElementChild);
}

function abrirModalDetalhes(veiculo) {
    criarEstruturaModalDetalhes();

    const modal = new bootstrap.Modal(document.getElementById('modalDetalhes'));

    const setText = (id, text) => {
        const el = document.getElementById(id);
        if (el) el.textContent = text ?? 'Não informado';
    };

    setText('detalhesModelo', veiculo.modelo);
    setText('detalhesMarca', veiculo.marca);
    setText('detalhesTipo', veiculo.tipo);
    setText('detalhesAno', veiculo.ano);
    setText('detalhesValor', veiculo.valor_compra ? `R$ ${parseFloat(veiculo.valor_compra).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}` : 'Não informado');
    setText('detalhesValorVenda', veiculo.valor_venda ? `R$ ${parseFloat(veiculo.valor_venda).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}` : 'Não informado');
    setText('detalhesKM', veiculo.km ? `${veiculo.km} km` : 'Não informado');
    setText('detalhesCor', veiculo.cor);
    setText('detalhesPlaca', veiculo.placa);
    setText('detalhesCombustivel', veiculo.combustivel);
    setText('detalhesStatus', veiculo.status);
    setText('detalhesObservacoes', veiculo.comentario || 'Sem observações.');

    const img = document.getElementById('detalhesImagem');
    if (img && veiculo.foto) {
        img.src = veiculo.foto;
        img.alt = `Foto do veículo ${veiculo.modelo || ''}`;
    } else if (img) {
        img.src = '';
        img.alt = 'Imagem não disponível';
    }

    modal.show();
}

document.addEventListener('click', function (event) {
    const btn = event.target.closest('.btn-detalhes');
    if (btn) {
        const id = btn.dataset.id;
        if (!id) {
            alert('ID do veículo não encontrado.');
            return;
        }

        fetch('../../back/vendedor/detalhes_veiculos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${encodeURIComponent(id)}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success' && data.veiculo) {
                abrirModalDetalhes(data.veiculo);
            } else {
                alert('Erro ao buscar detalhes: ' + (data.mensagem || 'Resposta inválida.'));
            }
        })
        .catch(err => {
            console.error('Erro ao buscar veículo:', err);
            alert('Erro na requisição.');
        });
    }
});


document.addEventListener('DOMContentLoaded', () => {
  // Função para exibir alertas
  const showAlert = (type = 'info', message = '', timeout = 3000) => {
    const container = document.getElementById('alertContainer') || criarContainerDeAlerta();
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.setAttribute('role', 'alert');
    alert.innerHTML = `
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    container.appendChild(alert);

    if (timeout) {
      setTimeout(() => {
        alert.classList.remove('show');
        alert.classList.add('hide');
        setTimeout(() => alert.remove(), 500);
      }, timeout);
    }
  };

  const criarContainerDeAlerta = () => {
    const container = document.createElement('div');
    container.id = 'alertContainer';
    Object.assign(container.style, {
      position: 'fixed',
      top: '20px',
      right: '20px',
      zIndex: '9999',
    });
    document.body.appendChild(container);
    return container;
  };

  // Clique em botão editar
  document.addEventListener('click', e => {
    const btnEditar = e.target.closest('.btn-editar');
    if (!btnEditar) return;

    const vehicleId = btnEditar.dataset.id;
    if (!vehicleId) {
      showAlert('danger', 'ID do veículo não encontrado.');
      return;
    }

    carregarDadosVeiculo(vehicleId);
  });

  // Envio do formulário
const formEditar = document.getElementById('formEditarVeiculo');
if (formEditar) {
    const placaEditInput = document.getElementById('editPlaca');
    if (placaEditInput) {
        placaEditInput.addEventListener('input', function(e) {
            let placa = e.target.value.replace(/[^\w]/g, '').toUpperCase();
            if (placa.length > 7) placa = placa.substring(0, 7);
            if (placa.length > 3) {
                if (/[A-Za-z]{3}[0-9][A-Za-z][0-9]{2}/.test(placa)) {
                    placa = placa.replace(/([A-Za-z]{3})([0-9])([A-Za-z])([0-9]{2})/, '$1$2$3$4');
                } else {
                    placa = placa.replace(/([A-Za-z]{3})([0-9]{4})/, '$1-$2');
                }
            }
            e.target.value = placa;
        });

        placaEditInput.addEventListener('blur', function() {
            if (!validarPlaca(this.value)) {
                this.classList.add('is-invalid');
                showAlert('warning', 'Formato de placa inválido! Use AAA-1234 ou ABC1D23');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }

    function validarPlaca(placa) {
        const regexPlacaAntiga = /^[A-Z]{3}-?\d{4}$/;
        const regexPlacaMercosul = /^[A-Z]{3}\d[A-Z]\d{2}$/;
        return regexPlacaAntiga.test(placa) || regexPlacaMercosul.test(placa);
    }

    function formataValor(valor) {
        if (!valor) return '';
        let bruto = valor.trim();
        if (bruto.includes('.') && bruto.includes(',')) {
            bruto = bruto.replace(/\./g, '').replace(',', '.');
        }
        return bruto;
    }

    formEditar.addEventListener('submit', e => {
        e.preventDefault();

        if (placaEditInput && !validarPlaca(placaEditInput.value)) {
            placaEditInput.classList.add('is-invalid');
            placaEditInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            placaEditInput.focus();
            showAlert('danger', 'Placa inválida! Use o formato AAA-1234 ou ABC1D23');
            return;
        }

        const btn = formEditar.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Salvando...';
        btn.disabled = true;

        const getValue = (id) => {
            const el = document.getElementById(id);
            return el.value.trim() === '' ? el.dataset.original : el.value.trim();
        };
        const getSelectValue = (id) => {
            const el = document.getElementById(id);
            return el.value !== '' ? el.value : el.dataset.original;
        };

        const formData = new FormData();
        formData.append('acao', 'editar');
        formData.append('id', getValue('editId'));
        formData.append('modelo', getValue('editModelo'));
        formData.append('marca', getValue('editMarca'));
        formData.append('ano', getValue('editAno'));
        formData.append('valor_compra', formataValor(getValue('editValor')));
        formData.append('valor_venda', formataValor(getValue('editValorVenda')));
        formData.append('km', getValue('editKm'));
        formData.append('cor', getValue('editCor'));
        formData.append('combustivel', getSelectValue('editCombustivel'));
        formData.append('tipo', getSelectValue('editTipo'));
        formData.append('status', getSelectValue('editStatus'));
        formData.append('placa', getValue('editPlaca'));
        formData.append('comentario', getValue('editObservacoes'));

        // Verifica imagem - só envia se houver arquivo selecionado
        const fileInput = document.getElementById('editImagem');
        if (fileInput && fileInput.files.length > 0) {
            formData.append('foto', fileInput.files[0]);
        }

        fetch('https://mygestorexample.codesky.com.br/back/vendedor/editar_veiculos.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(text => {
            try {
                const data = text ? JSON.parse(text) : {};
                if (!data || data.status === 'error') {
                    throw new Error(data.mensagem || 'Erro ao salvar as alterações');
                }

                showAlert('success', data.mensagem || 'Veículo atualizado com sucesso!');
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('modalEdicao'));
                    if (modal) modal.hide();
                    if (typeof atualizarTabelaVeiculos === 'function') {
                        atualizarTabelaVeiculos();
                    } else {
                        location.reload();
                    }
                }, 1500);
            } catch (error) {
                throw new Error('Erro ao processar a resposta do servidor');
            }
        })
        .catch(err => {
            console.error('Erro:', err);
            showAlert('danger', err.message || 'Erro ao salvar as alterações');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    });
}

// =========================
// Buscar e preencher dados
// =========================

const carregarDadosVeiculo = id => {
    showAlert('info', 'Carregando dados do veículo...', 2000);

    fetch('https://mygestorexample.codesky.com.br/back/vendedor/editar_veiculos.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ acao: 'buscar', id })
    })
    .then(res => {
        if (!res.ok) throw new Error('Erro na requisição');
        return res.json();
    })
    .then(data => {
        if (data.status === 'error') throw new Error(data.mensagem);
        preencherModalEdicao(data.veiculo);
        setTimeout(() => {
            new bootstrap.Modal(document.getElementById('modalEdicao')).show();
        }, 100);
    })
    .catch(err => {
        console.error('Erro ao carregar veículo:', err);
        showAlert('danger', err.message || 'Erro ao carregar dados do veículo');
    });
};

const preencherModalEdicao = veiculo => {
    const safe = (val, def = '') => val ?? def;
    const setValueAndOriginal = (id, value) => {
        const el = document.getElementById(id);
        if (el) {
            const val = safe(value);
            el.value = val;
            el.dataset.original = val;
        }
    };

    setValueAndOriginal('editId', veiculo.id);
    setValueAndOriginal('editModelo', veiculo.modelo);
    setValueAndOriginal('editMarca', veiculo.marca);
    setValueAndOriginal('editAno', veiculo.ano);
    setValueAndOriginal('editValor', veiculo.valor_compra);
    setValueAndOriginal('editValorVenda', veiculo.valor_venda);
    setValueAndOriginal('editKm', veiculo.km);
    setValueAndOriginal('editCor', veiculo.cor);
    setValueAndOriginal('editCombustivel', veiculo.combustivel);
    setValueAndOriginal('editTipo', veiculo.tipo);
    setValueAndOriginal('editStatus', veiculo.status);
    setValueAndOriginal('editPlaca', veiculo.placa);
    setValueAndOriginal('editObservacoes', veiculo.comentario);

    
    const preview = document.getElementById('editPreviewFoto');
    if (preview) {
        if (veiculo.imagem) {
            // Adiciona timestamp para evitar cache
            const timestamp = new Date().getTime();
            preview.src = veiculo.imagem + '?' + timestamp;
            preview.style.display = 'block';
            
            // Tratamento para caso a imagem não carregue
            preview.onerror = function() {
                this.style.display = 'none';
                console.error('Erro ao carregar a imagem:', veiculo.imagem);
            };
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    }
};
});
