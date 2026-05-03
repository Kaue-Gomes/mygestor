 async function verDetalhes(id) {
    try {
        const response = await fetch(`https://mygestorexample.codesky.com.br/back/administrador/funcionarios/get_funcionario_detalhe.php?id=${id}`);
        const result = await response.json();

        if (!result.success || !result.data) {
            Swal.fire('Erro', 'Não foi possível carregar os detalhes do funcionário.', 'error');
            return;
        }

        const funcionario = result.data;
        const conteudo = document.getElementById('conteudoModalDetalhesFuncionario');
        
        // Primeiro preenche o conteúdo
        conteudo.innerHTML = `
           <div class="employee-modal-content">
        <!-- Cabeçalho Premium -->
        <div class="employee-header">
            <div class="header-background"></div>
            <div class="header-content">
                <div class="employee-avatar">
                    <img src="${funcionario.foto}" alt="Foto do funcionário" class="avatar-img">
                    <div class="status-indicator ${funcionario.status}">
                        <div class="status-pulse"></div>
                    </div>
                </div>
                <div class="employee-info">
                    <h3 class="employee-name">${funcionario.nome}</h3>
                   
                    <div class="employee-meta">
                        <span class="status-badge status-${funcionario.status}">
                            <i class="fas fa-circle status-icon"></i>
                            ${funcionario.status.charAt(0).toUpperCase() + funcionario.status.slice(1)}
                        </span>
                        <span class="department-badge">
                            <i class="fas fa-building"></i>
                            ${funcionario.departamento.charAt(0).toUpperCase() + funcionario.departamento.slice(1)}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid de Informações -->
        <div class="info-grid">
            <!-- Informações de Contato -->
            <div class="info-section contact-section">
                <div class="section-title">
                    <div class="title-icon contact-icon">
                        <i class="fas fa-address-card"></i>
                    </div>
                    <h4>Contato</h4>
                </div>
                <div class="info-items">
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">E-mail</span>
                            <span class="item-value">${funcionario.email || 'Não informado'}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Telefone</span>
                            <span class="item-value">${funcionario.telefone || 'Não informado'}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações Pessoais -->
            <div class="info-section personal-section">
                <div class="section-title">
                    <div class="title-icon personal-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h4>Dados Pessoais</h4>
                </div>
                <div class="info-items">
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-birthday-cake"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Nascimento</span>
                            <span class="item-value">${funcionario.data_nascimento ? new Date(funcionario.data_nascimento).toLocaleDateString('pt-BR') : 'Não informado'}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Endereço</span>
                            <span class="item-value">${funcionario.endereco || 'Não informado'}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações Profissionais -->
            <div class="info-section professional-section">
                <div class="section-title">
                    <div class="title-icon professional-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h4>Informações Profissionais</h4>
                </div>
                <div class="info-items">
                    <div class="info-item salary-item">
                        <div class="item-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Salário</span>
                            <span class="item-value salary-value">
                                R$ ${funcionario.salario ? parseFloat(funcionario.salario).toLocaleString('pt-BR', {minimumFractionDigits: 2}) : '0,00'}
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="item-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="item-content">
                            <span class="item-label">Admissão</span>
                            <span class="item-value">${funcionario.tempo_empresa ? new Date(funcionario.tempo_empresa).toLocaleDateString('pt-BR') : 'Não informado'}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        `;
        
        // Depois obtém a instância do modal e mostra
        const modalElement = document.getElementById('modalDetalhesFuncionario');
        const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
        modal.show();

    } catch (error) {
        console.error('Erro ao buscar detalhes:', error);
        Swal.fire('Erro', 'Erro ao buscar os detalhes.', 'error');
    }
}
