// Função para carregar os funcionários no <select>
async function selectFuncionarioHistorico() {
    try {
        const res = await fetch('https://mygestorexample.codesky.com.br/back/administrador/funcionarios/get_funcionarios.php');
        const data = await res.json();

        if (data.success && Array.isArray(data.data)) {
            const select = document.getElementById('selectFuncionarioHistorico');

            // Limpa opções anteriores
            select.innerHTML = '<option value="">Selecione um funcionário</option>';

            data.data.forEach(funcionario => {
                const option = document.createElement('option');
                option.value = funcionario.id;
                option.textContent = funcionario.nome;
                select.appendChild(option);
            });
        } else {
            console.error('Resposta inesperada da API de funcionários:', data);
        }
    } catch (error) {
        console.error('Erro ao carregar funcionários:', error);
    }
}

// Função para carregar o histórico do funcionário selecionado
async function carregarHistorico() {
    const select = document.getElementById('selectFuncionarioHistorico');
    const funcionarioId = parseInt(select.value);

    // Verificando se o ID realmente está vindo corretamente
  
    if (!funcionarioId) {
        Swal.fire('Atenção', 'Selecione um funcionário', 'warning');
        return;
    }

    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/funcionarios/get_historico.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${funcionarioId}`
        });

        if (!response.ok) {
            throw new Error('Erro ao buscar histórico');
        }

        const data = await response.json();
       
      

        if (!data.success) {
            Swal.fire('Erro', data.message || 'Erro desconhecido no servidor', 'error');
            return;
        }

        if (!Array.isArray(data.data)) {
           
            throw new Error('Formato de dados inválido');
        }

        exibirHistorico(data.data);
    } catch (error) {
        console.error("Erro ao carregar histórico:", error);
        Swal.fire('Erro', 'Não foi possível carregar o histórico do funcionário.', 'error');
    }
}

// Função que carrega os funcionários do backend para o select
async function selectFuncionarioHistorico() {
  try {
    const res = await fetch('https://mygestorexample.codesky.com.br/back/administrador/funcionarios/get_funcionarios.php');
    
    if (!res.ok) {
      throw new Error(`Erro HTTP: ${res.status}`);
    }
    
    const data = await res.json();

    if (data.success && Array.isArray(data.data)) {
      const select = document.getElementById('selectFuncionarioHistorico');
      select.innerHTML = '<option value="">Selecione um funcionário</option>';

      data.data.forEach(funcionario => {
        const option = document.createElement('option');
        option.value = funcionario.id;
        option.textContent = funcionario.nome;
        select.appendChild(option);
      });
    } else {
      throw new Error('Formato inesperado da resposta dos funcionários');
    }
  } catch (error) {
    // Você pode adicionar aqui uma notificação visual para o usuário se necessário
    // Exemplo: mostrarToast('Erro ao carregar funcionários', 'error');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const botao = document.getElementById('btnCarregarHistorico');


  botao.addEventListener('click', () => {
  
    carregarHistorico(); // chama a função que carrega o histórico ao clicar no botão
  });

  selectFuncionarioHistorico(); // chama essa função para preencher o select logo que a página carregar
});


function exibirHistorico(historico) {
    const content = document.getElementById('historicoContent');

    if (historico.length === 0) {
        content.innerHTML = `
            <div class="empty-state text-center py-5">
                <div class="empty-state-icon mb-4">
                    <div class=" rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-history text-muted" style="font-size: 2rem;"></i>
                    </div>
                </div>
                <h5 class="text-muted mb-2">Histórico Vazio</h5>
                <p class="text-muted mb-0">Não há registros de histórico disponíveis para este funcionário.</p>
            </div>
        `;
        return;
    }

    const historicoOrdenado = [...historico].sort((a, b) => new Date(b.data) - new Date(a.data));

    content.innerHTML = `
        <div class="historico-wrapper">
            <div class="historico-header mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div>
                        <h5 class="mb-1 fw-bold">Histórico do Funcionário</h5>
                        <small class="text-muted">${historico.length} registro${historico.length !== 1 ? 's' : ''} encontrado${historico.length !== 1 ? 's' : ''}</small>
                    </div>
                    <div class="historico-stats">
                        <span class="badge bg-primary rounded-pill">${historico.length}</span>
                    </div>
                </div>
                <div class="mt-3">
                    <input type="text" id="pesquisaHistorico" class="form-control" placeholder="Pesquisar por nome do cliente ou forma de pagamento...">
                </div>
            </div>

            <div class="timeline-container" id="listaHistorico">
                <div class="timeline-line"></div>
                ${gerarItensTimeline(historicoOrdenado)}
            </div>
        </div>
    `;

    document.getElementById('pesquisaHistorico').addEventListener('input', function (e) {
        const termo = e.target.value.toLowerCase();
        const filtrado = historicoOrdenado.filter(item =>
            (item.cliente && item.cliente.toLowerCase().includes(termo)) ||
            (item.forma_pagamento && item.forma_pagamento.toLowerCase().includes(termo))
        );

        document.getElementById('listaHistorico').innerHTML = `
            <div class="timeline-line"></div>
            ${gerarItensTimeline(filtrado)}
        `;
    });
}

function gerarItensTimeline(lista) {
    return lista.map((item, index) => {
        const isRecent = index < 3;
        const dataFormatada = formatarData(item.data);
        const tipoItem = classificarTipoItem(item);

        return `
            <div class="timeline-item ${isRecent ? 'timeline-item-recent' : ''}" data-aos="fade-up" data-aos-delay="${index * 100}">
                <div class="timeline-marker ${tipoItem.classe}">
                    <i class="fas ${item.icon || tipoItem.icon}"></i>
                </div>
                <div class="timeline-content">
                    <div class="timeline-card">
                        <div class="card-header-custom d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <span class="status-badge ${tipoItem.badgeClasse}">${tipoItem.label}</span>
                                ${isRecent ? '<span class="badge bg-success ms-2 small">Recente</span>' : ''}
                            </div>
                            <small class="text-muted fw-medium">${dataFormatada.relativa}</small>
                        </div>
                        <div class="timeline-body">
                            <h6 class="timeline-title mb-2">${item.titulo}</h6>
                            <p class="timeline-description mb-2">${item.descricao}</p>
                            <div class="timeline-meta d-flex align-items-center text-muted small">
                                <i class="fas fa-calendar-alt me-1"></i>
                                <span>${dataFormatada.completa}</span>
                                ${item.usuario ? `
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-user me-1"></i>
                                    <span>Por: ${item.usuario}</span>
                                ` : ''}
                            </div>
                            ${item.observacoes ? `
                                <div class="timeline-notes mt-2 p-2 ">
                                    <small class="text-muted">
                                        <i class="fas fa-sticky-note me-1"></i>
                                        ${item.observacoes}
                                    </small>
                                </div>
                            ` : ''}
                                          <button class="btn btn-sm btn-outline-info mt-2" 
    onclick='abrirModalDetalhes(${JSON.stringify(item)})'>
    <i class="fas fa-info-circle me-1"></i> Ver Detalhes
</button>
                    </div>
                        </div>
                </div>
            </div>
            

        `;
    }).join('');
}

function abrirModalDetalhes(item) {
    const modalBody = document.getElementById('modalDetalhesBody');
    
    // Define o tipo de pagamento com ícones e formatação melhorada
    let detalhesPagamento = '';
    let iconePagamento = '';
    
    if (item.pagamento_dinheiro) {
        iconePagamento = '<i class="fas fa-money-bill-wave text-success"></i>';
        detalhesPagamento = `
            <div class="payment-card bg-success bg-opacity-10 border border-success border-opacity-25">
                <div class="d-flex align-items-center mb-2">
                    ${iconePagamento}
                    <span class="ms-2 fw-semibold text-success">Pagamento em Dinheiro</span>
                </div>
                <div class="payment-amount">R$ ${parseFloat(item.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</div>
            </div>
        `;
    } else if (item.pagamento_pix) {
        iconePagamento = '<i class="fas fa-qrcode text-primary"></i>';
        detalhesPagamento = `
            <div class="payment-card bg-primary bg-opacity-10 border border-primary border-opacity-25">
                <div class="d-flex align-items-center mb-2">
                    ${iconePagamento}
                    <span class="ms-2 fw-semibold text-primary">Pagamento via PIX</span>
                </div>
                <div class="payment-amount">R$ ${parseFloat(item.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</div>
            </div>
        `;
    } else if (item.financiamento_valor) {
        iconePagamento = '<i class="fas fa-university text-warning"></i>';
        detalhesPagamento = `
            <div class="payment-card bg-warning bg-opacity-10 border border-warning border-opacity-25">
                <div class="d-flex align-items-center mb-2">
                    ${iconePagamento}
                    <span class="ms-2 fw-semibold text-warning">Financiamento Bancário</span>
                </div>
                <div class="row g-2">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Banco</small>
                        <span class="fw-medium">${item.financiamento_banco}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Valor Financiado</small>
                        <span class="fw-medium">R$ ${parseFloat(item.financiamento_valor).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Parcelas</small>
                        <span class="fw-medium">${item.financiamento_vezes}x</span>
                    </div>
                </div>
            </div>
        `;
    } else if (item.cartao_valor) {
        iconePagamento = '<i class="fas fa-credit-card text-info"></i>';
        detalhesPagamento = `
            <div class="payment-card bg-info bg-opacity-10 border border-info border-opacity-25">
                <div class="d-flex align-items-center mb-2">
                    ${iconePagamento}
                    <span class="ms-2 fw-semibold text-info">Pagamento no Cartão</span>
                </div>
                <div class="row g-2">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Valor</small>
                        <span class="fw-medium">R$ ${parseFloat(item.cartao_valor).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Parcelas</small>
                        <span class="fw-medium">${item.cartao_vezes}x de R$ ${parseFloat(item.cartao_parcelas).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
                    </div>
                </div>
            </div>
        `;
    } else {
        iconePagamento = '<i class="fas fa-question-circle text-secondary"></i>';
        detalhesPagamento = `
            <div class="payment-card bg-secondary bg-opacity-10 border border-secondary border-opacity-25">
                <div class="d-flex align-items-center">
                    ${iconePagamento}
                    <span class="ms-2 fw-semibold text-secondary">Forma de pagamento não especificada</span>
                </div>
            </div>
        `;
    }
    
    // Formata CPF se existir
    const cpfFormatado = item.cliente_cpf ? formatarCPF(item.cliente_cpf) : 'Não informado';
    
    // Define status com badge colorido
    const getStatusBadge = (status) => {
        const statusMap = {
            'Concluída': 'success',
            'Pendente': 'warning',
            'Cancelada': 'danger',
            'Em Andamento': 'info'
        };
        const badgeClass = statusMap[status] || 'secondary';
        return `<span class="badge bg-${badgeClass} fs-6">${status}</span>`;
    };
    
    const caminhoFoto = item.veiculo_foto ? item.veiculo_foto : '../../assets/img/sem-foto.jpg';
    
    modalBody.innerHTML = `

        <!-- Cabeçalho da Venda -->
        <div class="info-card" style="border-left-color: #28a745;">
            <div class="section-title">
                <i class="fas fa-handshake text-success"></i>
                Resumo da Venda
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Data da Venda</span>
                        <span class="info-value">${new Date(item.data_venda).toLocaleDateString('pt-BR')}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status</span>
                        <span class="info-value">${getStatusBadge(item.status)}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Valor Total</span>
                        <span class="info-value value-highlight">R$ ${parseFloat(item.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
                    </div>
                    ${item.comentario ? `
                    <div class="info-item">
                        <span class="info-label">Observações</span>
                        <span class="info-value">${item.comentario}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Informações do Veículo -->
            <div class="col-lg-6">
                <div class="info-card" style="border-left-color: #17a2b8;">
                    <div class="section-title">
                        <i class="fas fa-car text-info"></i>
                        Veículo
                    </div>
                    
                    ${caminhoFoto ? `
                        <div class="text-center mb-3">
                            <img src="${caminhoFoto}" class="vehicle-image img-fluid" style="max-height: 180px; max-width: 100%;" onclick="window.open('${caminhoFoto}', '_blank')">
                        </div>
                    ` : `
                        <div class="text-center mb-3 p-4" style="background: #f8f9fa; border-radius: 12px; border: 2px dashed #dee2e6;">
                            <i class="fas fa-image text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2 mb-0">Nenhuma foto disponível</p>
                        </div>
                    `}
                    
                    <div class="info-item">
                        <span class="info-label">Marca/Modelo</span>
                        <span class="info-value">${item.veiculo_marca} ${item.veiculo_modelo}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Placa</span>
                        <span class="info-value">${item.veiculo_placa}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Cor</span>
                        <span class="info-value">${item.veiculo_cor}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Quilometragem</span>
                        <span class="info-value">${parseInt(item.veiculo_km).toLocaleString('pt-BR')} km</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Combustível</span>
                        <span class="info-value">${item.combustivel}</span>
                    </div>
                </div>
            </div>

            <!-- Informações do Cliente -->
            <div class="col-lg-6">
                <div class="info-card" style="border-left-color: #6f42c1;">
                    <div class="section-title">
                        <i class="fas fa-user text-primary"></i>
                        Cliente
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Nome</span>
                        <span class="info-value">${item.cliente}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">CPF</span>
                        <span class="info-value">${cpfFormatado}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">RG</span>
                        <span class="info-value">${item.cliente_rg || 'Não informado'}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Telefone</span>
                        <span class="info-value">${item.cliente_numero || 'Não informado'}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">${item.cliente_email || 'Não informado'}</span>
                    </div>
                </div>

                <!-- Endereço -->
                <div class="info-card" style="border-left-color: #fd7e14;">
                    <div class="section-title">
                        <i class="fas fa-map-marker-alt text-warning"></i>
                        Endereço
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Logradouro</span>
                        <span class="info-value">${item.cliente_rua || 'Não informado'}, ${item.cliente_numero_endereco || 'S/N'}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Bairro</span>
                        <span class="info-value">${item.cliente_bairro || 'Não informado'}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Cidade/UF</span>
                        <span class="info-value">${item.cliente_cidade || 'Não informado'}/${item.cliente_uf || 'Não informado'}</span>
                    </div>
                    ${item.cliente_referencia ? `
                    <div class="info-item">
                        <span class="info-label">Referência</span>
                        <span class="info-value">${item.cliente_referencia}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>

        <!-- Forma de Pagamento -->
        <div class="info-section">
            <div class="section-title">
                <i class="fas fa-credit-card"></i>
                Forma de Pagamento
            </div>
            ${detalhesPagamento}
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('modalDetalhes'));
    modal.show();
}
