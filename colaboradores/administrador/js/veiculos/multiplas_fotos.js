// Sistema de Múltiplas Fotos para Veículos

class GerenciadorFotosVeiculo {
    constructor(containerId, veiculoId) {
        this.container = document.getElementById(containerId);
        this.veiculoId = veiculoId;
        this.fotos = [];
        this.fotosPrincipais = [];
        this.init();
    }

    init() {
        this.criarInterface();
        this.carregarFotosExistentes();
        this.inicializarEventos();
    }

    criarInterface() {
        this.container.innerHTML = `
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-images me-2"></i>Gerenciar Fotos do Veículo
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Área de Upload -->
                    <div class="mb-4">
                        <label class="form-label">📸 Adicionar Fotos</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="upload-area border-2 border-dashed border-secondary rounded p-4 text-center">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <p class="mb-2">Arraste e solte fotos aqui ou</p>
                                    <input type="file" id="inputFotos" multiple accept="image/*" class="d-none">
                                    <button type="button" class="btn btn-primary" onclick="document.getElementById('inputFotos').click()">
                                        <i class="fas fa-plus me-2"></i>Selecionar Fotos
                                    </button>
                                    <p class="small text-muted mt-2">Máximo 10MB por foto</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">🔗 Ou adicionar por URL</label>
                                    <div class="input-group">
                                        <input type="url" id="inputUrlFoto" class="form-control" placeholder="https://exemplo.com/foto.jpg">
                                        <button type="button" class="btn btn-outline-secondary" id="btnAdicionarUrl">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de Fotos -->
                    <div class="mb-3">
                        <h6>📷 Fotos do Veículo</h6>
                        <div id="listaFotos" class="row g-3">
                            <!-- Fotos serão inseridas aqui -->
                        </div>
                    </div>

                    <!-- Controles -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button type="button" class="btn btn-success" id="btnSalvarFotos">
                                <i class="fas fa-save me-2"></i>Salvar Fotos
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="btnLimparFotos">
                                <i class="fas fa-trash me-2"></i>Limpar Todas
                            </button>
                        </div>
                        <div class="text-muted">
                            <small>Clique em uma foto para definir como principal</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    inicializarEventos() {
        // Upload de arquivos
        const inputFotos = document.getElementById('inputFotos');
        inputFotos.addEventListener('change', (e) => this.handleFileSelect(e));

        // Upload por URL
        document.getElementById('btnAdicionarUrl').addEventListener('click', () => this.adicionarFotoPorUrl());

        // Drag and drop
        const uploadArea = this.container.querySelector('.upload-area');
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('border-primary');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('border-primary');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('border-primary');
            this.handleFileDrop(e);
        });

        // Botões de ação
        document.getElementById('btnSalvarFotos').addEventListener('click', () => this.salvarFotos());
        document.getElementById('btnLimparFotos').addEventListener('click', () => this.limparFotos());
    }

    async carregarFotosExistentes() {
        try {
            const response = await fetch(`https://mygestorexample.codesky.com.br/back/administrador/veiculos/get_fotos_veiculo.php?id_veiculo=${this.veiculoId}`);
            const data = await response.json();

            if (data.success && data.fotos) {
                this.fotos = data.fotos.map(foto => ({
                    id: foto.id,
                    url: foto.foto_url,
                    ordem: foto.ordem,
                    principal: foto.principal == 1,
                    legado: foto.legado || false
                }));
                this.renderizarFotos();
            }
        } catch (error) {
            console.error('Erro ao carregar fotos:', error);
            this.mostrarNotificacao('Erro ao carregar fotos existentes', 'error');
        }
    }

    handleFileSelect(event) {
        const files = Array.from(event.target.files);
        this.processarArquivos(files);
    }

    handleFileDrop(event) {
        const files = Array.from(event.dataTransfer.files);
        this.processarArquivos(files);
    }

    processarArquivos(files) {
        const imagens = files.filter(file => file.type.startsWith('image/'));
        
        imagens.forEach(file => {
            if (file.size > 10 * 1024 * 1024) {
                this.mostrarNotificacao(`Arquivo ${file.name} é muito grande (máximo 10MB)`, 'warning');
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                const novaFoto = {
                    id: 'temp_' + Date.now() + Math.random(),
                    url: e.target.result,
                    nome: file.name,
                    arquivo: file,
                    ordem: this.fotos.length + 1,
                    principal: this.fotos.length === 0 // Primeira foto como principal
                };
                
                this.fotos.push(novaFoto);
                this.renderizarFotos();
            };
            reader.readAsDataURL(file);
        });
    }

    adicionarFotoPorUrl() {
        const input = document.getElementById('inputUrlFoto');
        const url = input.value.trim();

        if (!url) {
            this.mostrarNotificacao('Digite uma URL válida', 'warning');
            return;
        }

        if (!this.validarUrl(url)) {
            this.mostrarNotificacao('URL inválida', 'warning');
            return;
        }

        const novaFoto = {
            id: 'url_' + Date.now(),
            url: url,
            nome: 'Foto por URL',
            ordem: this.fotos.length + 1,
            principal: this.fotos.length === 0
        };

        this.fotos.push(novaFoto);
        this.renderizarFotos();
        input.value = '';
    }

    validarUrl(url) {
        try {
            new URL(url);
            return true;
        } catch {
            return false;
        }
    }

    renderizarFotos() {
        const container = document.getElementById('listaFotos');
        container.innerHTML = '';

        if (this.fotos.length === 0) {
            container.innerHTML = `
                <div class="col-12 text-center text-muted">
                    <i class="fas fa-images fa-3x mb-3"></i>
                    <p>Nenhuma foto adicionada</p>
                </div>
            `;
            return;
        }

        this.fotos.forEach((foto, index) => {
            const fotoElement = this.criarElementoFoto(foto, index);
            container.appendChild(fotoElement);
        });
    }

    criarElementoFoto(foto, index) {
        const div = document.createElement('div');
        div.className = 'col-md-3 col-sm-4 col-6';
        div.innerHTML = `
            <div class="card foto-item ${foto.principal ? 'border-primary' : ''}" data-foto-id="${foto.id}">
                <div class="card-img-top position-relative" style="height: 150px; overflow: hidden;">
                    <img src="${foto.url}" class="w-100 h-100" style="object-fit: cover;" 
                         alt="Foto ${index + 1}" onerror="this.src='../../assets/img/sem-foto.jpg'">
                    ${foto.principal ? '<span class="badge bg-primary position-absolute top-0 start-0 m-2">Principal</span>' : ''}
                    <div class="position-absolute top-0 end-0 m-2">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remover-foto" title="Remover">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Foto ${index + 1}</small>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-primary btn-definir-principal" 
                                    ${foto.principal ? 'disabled' : ''} title="Definir como principal">
                                <i class="fas fa-star"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-mover" 
                                    ${index === 0 ? 'disabled' : ''} title="Mover para cima">
                                <i class="fas fa-arrow-up"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-mover" 
                                    ${index === this.fotos.length - 1 ? 'disabled' : ''} title="Mover para baixo">
                                <i class="fas fa-arrow-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Eventos dos botões
        div.querySelector('.btn-remover-foto').addEventListener('click', () => this.removerFoto(foto.id));
        div.querySelector('.btn-definir-principal').addEventListener('click', () => this.definirPrincipal(foto.id));
        
        const btnMover = div.querySelectorAll('.btn-mover');
        btnMover[0].addEventListener('click', () => this.moverFoto(index, 'up'));
        btnMover[1].addEventListener('click', () => this.moverFoto(index, 'down'));

        return div;
    }

    removerFoto(fotoId) {
        Swal.fire({
            title: 'Remover foto?',
            text: 'Esta ação não pode ser desfeita',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, remover',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.fotos = this.fotos.filter(f => f.id !== fotoId);
                
                // Se a foto removida era principal, definir a próxima como principal
                if (this.fotos.length > 0 && !this.fotos.some(f => f.principal)) {
                    this.fotos[0].principal = true;
                }
                
                this.reordenarFotos();
                this.renderizarFotos();
            }
        });
    }

    definirPrincipal(fotoId) {
        this.fotos.forEach(foto => {
            foto.principal = foto.id === fotoId;
        });
        this.renderizarFotos();
    }

    moverFoto(index, direcao) {
        if (direcao === 'up' && index > 0) {
            [this.fotos[index], this.fotos[index - 1]] = [this.fotos[index - 1], this.fotos[index]];
        } else if (direcao === 'down' && index < this.fotos.length - 1) {
            [this.fotos[index], this.fotos[index + 1]] = [this.fotos[index + 1], this.fotos[index]];
        }
        this.reordenarFotos();
        this.renderizarFotos();
    }

    reordenarFotos() {
        this.fotos.forEach((foto, index) => {
            foto.ordem = index + 1;
        });
    }

    async salvarFotos() {
        if (this.fotos.length === 0) {
            this.mostrarNotificacao('Adicione pelo menos uma foto', 'warning');
            return;
        }

        try {
            const formData = new FormData();
            formData.append('id_veiculo', this.veiculoId);
            formData.append('remover_existentes', '1');

            // Separar fotos por arquivo e URL
            const fotosArquivo = this.fotos.filter(f => f.arquivo);
            const fotosUrl = this.fotos.filter(f => !f.arquivo && !f.legado);
            const fotosPrincipais = this.fotos.filter(f => f.principal).map(f => f.nome || f.url);

            // Adicionar arquivos
            fotosArquivo.forEach(foto => {
                formData.append('fotos[]', foto.arquivo);
            });

            // Adicionar URLs
            if (fotosUrl.length > 0) {
                formData.append('fotos_urls', JSON.stringify(fotosUrl.map(f => f.url)));
            }

            // Adicionar fotos principais
            if (fotosPrincipais.length > 0) {
                formData.append('fotos_principais', JSON.stringify(fotosPrincipais));
            }

            // Adicionar ordem
            const ordemFotos = {};
            this.fotos.forEach(foto => {
                if (foto.id && !foto.id.startsWith('temp_') && !foto.id.startsWith('url_')) {
                    ordemFotos[foto.id] = foto.ordem;
                }
            });
            if (Object.keys(ordemFotos).length > 0) {
                formData.append('ordem_fotos', JSON.stringify(ordemFotos));
            }

            const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/veiculos/upload_multiplas_fotos.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                this.mostrarNotificacao('Fotos salvas com sucesso!', 'success');
                await this.carregarFotosExistentes(); // Recarregar para obter IDs reais
            } else {
                throw new Error(data.message);
            }

        } catch (error) {
            console.error('Erro ao salvar fotos:', error);
            this.mostrarNotificacao('Erro ao salvar fotos: ' + error.message, 'error');
        }
    }

    limparFotos() {
        Swal.fire({
            title: 'Limpar todas as fotos?',
            text: 'Esta ação removerá todas as fotos do veículo',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, limpar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                this.fotos = [];
                this.renderizarFotos();
            }
        });
    }

    mostrarNotificacao(mensagem, tipo = 'info') {
        Swal.fire({
            title: mensagem,
            icon: tipo,
            timer: 3000,
            showConfirmButton: false
        });
    }

    // Método para obter a foto principal
    getFotoPrincipal() {
        const fotoPrincipal = this.fotos.find(f => f.principal);
        return fotoPrincipal ? fotoPrincipal.url : null;
    }

    // Método para obter todas as fotos
    getTodasFotos() {
        return this.fotos.map(f => f.url);
    }
}

// Função global para inicializar o gerenciador
window.inicializarGerenciadorFotos = function(containerId, veiculoId) {
    return new GerenciadorFotosVeiculo(containerId, veiculoId);
};
