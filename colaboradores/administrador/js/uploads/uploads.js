// Variáveis globais
let currentFile = null;
let previewData = [];
let validationResults = [];

// Campos obrigatórios e opcionais
const requiredFields = ['marca', 'modelo', 'ano', 'tipo ', 'valor_venda', 'valor_compra', 'cor', 'combustivel', 'km', 'placa', 'status', 'categoria', 'tipo'];
const optionalFields = ['comentario'];
const allFields = [...requiredFields, ...optionalFields];

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
});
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
function initializeEventListeners() {
    // Upload zone
    const uploadZone = document.getElementById('uploadZone');
    const fileInput = document.getElementById('fileInput');

    uploadZone.addEventListener('dragover', handleDragOver);
    uploadZone.addEventListener('dragleave', handleDragLeave);
    uploadZone.addEventListener('drop', handleDrop);
    uploadZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', handleFileSelect);

    // Botões
    document.getElementById('btnDownloadTemplate').addEventListener('click', downloadTemplate);
    document.getElementById('btnProcessFile').addEventListener('click', processFile);
    document.getElementById('removeFile').addEventListener('click', removeFile);
    document.getElementById('showErrors').addEventListener('change', filterPreview);
}

// Manipulação de arquivos
function handleDragOver(e) {
    e.preventDefault();
    e.currentTarget.classList.add('dragover');
}

function handleDragLeave(e) {
    e.currentTarget.classList.remove('dragover');
}

function handleDrop(e) {
    e.preventDefault();
    e.currentTarget.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        handleFile(files[0]);
    }
}

function handleFileSelect(e) {
    const file = e.target.files[0];
    if (file) {
        handleFile(file);
    }
}

function handleFile(file) {
    // Validar tipo de arquivo
    const allowedTypes = [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel',
        'text/csv'
    ];

    if (!allowedTypes.includes(file.type)) {
        Swal.fire({
            icon: 'error',
            title: 'Tipo de arquivo não suportado',
            text: 'Por favor, selecione um arquivo .xlsx, .xls ou .csv'
        });
        return;
    }

    // Validar tamanho (10MB)
    if (file.size > 10 * 1024 * 1024) {
        Swal.fire({
            icon: 'error',
            title: 'Arquivo muito grande',
            text: 'O arquivo deve ter no máximo 10MB'
        });
        return;
    }

    currentFile = file;
    showFileInfo(file);
    readFile(file);
}

function showFileInfo(file) {
    document.getElementById('fileName').textContent = file.name;
    document.getElementById('fileSize').textContent = formatFileSize(file.size);
    document.getElementById('fileType').textContent = file.type.split('/').pop().toUpperCase();
    
    document.getElementById('uploadZone').style.display = 'none';
    document.getElementById('fileInfo').style.display = 'block';
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function removeFile() {
    currentFile = null;
    previewData = [];
    validationResults = [];
    
    document.getElementById('fileInput').value = '';
    document.getElementById('uploadZone').style.display = 'block';
    document.getElementById('fileInfo').style.display = 'none';
    document.getElementById('previewSection').style.display = 'none';
    document.getElementById('btnProcessFile').disabled = true;
}

function readFile(file) {
    const reader = new FileReader();
    
    reader.onload = function(e) {
        const data = e.target.result;
        
        if (file.type === 'text/csv') {
            parseCSV(data);
        } else {
            parseExcel(data);
        }
    };

    if (file.type === 'text/csv') {
        reader.readAsText(file);
    } else {
        reader.readAsArrayBuffer(file);
    }
}

function parseCSV(data) {
    Papa.parse(data, {
        header: true,
        skipEmptyLines: true,
        complete: function(results) {
            processData(results.data);
        },
        error: function(error) {
            console.error('Erro ao processar CSV:', error);
            Swal.fire({
                icon: 'error',
                title: 'Erro no arquivo',
                text: 'Não foi possível processar o arquivo CSV'
            });
        }
    });
}

function parseExcel(data) {
    try {
        const workbook = XLSX.read(data, { type: 'array' });
        const firstSheetName = workbook.SheetNames[0];
        const worksheet = workbook.Sheets[firstSheetName];
        const jsonData = XLSX.utils.sheet_to_json(worksheet);
        
        processData(jsonData);
    } catch (error) {
        console.error('Erro ao processar Excel:', error);
        Swal.fire({
            icon: 'error',
            title: 'Erro no arquivo',
            text: 'Não foi possível processar o arquivo Excel'
        });
    }
}

function processData(data) {
    if (data.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Arquivo vazio',
            text: 'O arquivo não contém dados para processar'
        });
        return;
    }

    previewData = data;
    validationResults = validateData(data);
    const stats = calculateStats(validationResults);
    
    showPreview(data, validationResults);
    
    document.getElementById('btnProcessFile').disabled = stats.valid === 0;
}

function validateData(data) {
    return data.map((row, index) => {
        const errors = [];
        const warnings = [];

        // Verificar campos obrigatórios
        requiredFields.forEach(field => {
            if (!row[field] || row[field].toString().trim() === '') {
                errors.push(`Campo obrigatório '${field}' não informado`);
            }
        });

        // Validações específicas
        if (row.ano && (isNaN(row.ano) || row.ano < 1900 || row.ano > new Date().getFullYear() + 1)) {
            errors.push('Ano inválido');
        }

        if (row.valor_venda && (isNaN(row.valor_venda) || parseFloat(row.valor_venda) <= 0)) {
            errors.push('Valor de venda inválido');
        }

        if (row.valor_compra && (isNaN(row.valor_compra) || parseFloat(row.valor_compra) < 0)) {
            warnings.push('Valor de compra inválido');
        }

        if (row.km && (isNaN(row.km) || parseFloat(row.km) < 0)) {
            warnings.push('Quilometragem inválida');
        }

        if (row.status && !['DISPONIVEL', 'RESERVADO', 'VENDIDO'].includes(row.status.toUpperCase())) {
            warnings.push('Status inválido (use: DISPONIVEL, RESERVADO, VENDIDO)');
        }

        // Validar combustível
        if (row.combustivel && !['GASOLINA', 'ETANOL', 'FLEX', 'DIESEL', 'GNV', 'ELETRICO', 'HIBRIDO'].includes(row.combustivel.toUpperCase())) {
            warnings.push('Tipo de combustível inválido');
        }

        // Validar placa (formato brasileiro)
        if (row.placa && !/^[A-Z]{3}[0-9]{4}$|^[A-Z]{3}[0-9][A-Z][0-9]{2}$/.test(row.placa.toUpperCase().replace(/[^A-Z0-9]/g, ''))) {
            warnings.push('Formato de placa inválido');
        }

        return {
            index: index + 1,
            row: row,
            errors: errors,
            warnings: warnings,
            status: errors.length > 0 ? 'error' : warnings.length > 0 ? 'warning' : 'success'
        };
    });
}


function calculateStats(validationResults) {
    const total = validationResults.length;
    const valid = validationResults.filter(r => r.status === 'success').length;
    const errors = validationResults.filter(r => r.status === 'error').length;
    const warnings = validationResults.filter(r => r.status === 'warning').length;

    return { total, valid, errors, warnings };
}

function showPreview(data, validationResults) {
    if (data.length === 0) return;

    const headers = Object.keys(data[0]);
    const previewSection = document.getElementById('previewSection');
    const tableHeader = document.getElementById('previewTableHeader');
    const tableBody = document.getElementById('previewTableBody');

    // Limpar tabela anterior
    tableHeader.innerHTML = '';
    tableBody.innerHTML = '';

    // Adicionar cabeçalhos
    const headerRow = document.createElement('tr');
    
    // Coluna de linha
    const lineHeader = document.createElement('th');
    lineHeader.textContent = '#';
    lineHeader.style.width = '50px';
    headerRow.appendChild(lineHeader);

    // Coluna de status
    const statusHeader = document.createElement('th');
    statusHeader.textContent = 'Status';
    statusHeader.style.width = '80px';
    headerRow.appendChild(statusHeader);

    // Colunas de dados
    headers.forEach(header => {
        const th = document.createElement('th');
        th.textContent = header;
        
        if (requiredFields.includes(header)) {
            th.innerHTML += ' <span class="text-danger">*</span>';
        }
        
        headerRow.appendChild(th);
    });

    // Coluna de erros/avisos
    const messagesHeader = document.createElement('th');
    messagesHeader.textContent = 'Mensagens';
    messagesHeader.style.width = '200px';
    headerRow.appendChild(messagesHeader);

    tableHeader.appendChild(headerRow);

    // Adicionar dados
    validationResults.forEach((validation, index) => {
        const row = document.createElement('tr');
        
        // Aplicar classe de status
        if (validation.status === 'error') {
            row.classList.add('error-row');
        } else if (validation.status === 'warning') {
            row.classList.add('warning-row');
        } else {
            row.classList.add('success-row');
        }

        // Coluna de linha
        const lineCell = document.createElement('td');
        lineCell.textContent = validation.index;
        lineCell.className = 'text-center';
        row.appendChild(lineCell);

        // Coluna de status
        const statusCell = document.createElement('td');
        statusCell.className = 'text-center';
        
        if (validation.status === 'error') {
            statusCell.innerHTML = '<i class="fas fa-times-circle text-danger"></i>';
        } else if (validation.status === 'warning') {
            statusCell.innerHTML = '<i class="fas fa-exclamation-triangle text-warning"></i>';
        } else {
            statusCell.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
        }
        
        row.appendChild(statusCell);

        // Colunas de dados
        headers.forEach(header => {
            const cell = document.createElement('td');
            const value = validation.row[header];
            
            if (value === null || value === undefined || value === '') {
                cell.innerHTML = '<span class="text-muted">-</span>';
            } else {
                cell.textContent = value;
            }
            
            row.appendChild(cell);
        });

        // Coluna de mensagens
        const messagesCell = document.createElement('td');
        const messages = [...validation.errors, ...validation.warnings];
        
        if (messages.length > 0) {
            const messagesList = document.createElement('ul');
            messagesList.className = 'list-unstyled mb-0 small';
            
            messages.forEach(message => {
                const listItem = document.createElement('li');
                listItem.textContent = message;
                
                if (validation.errors.includes(message)) {
                    listItem.className = 'text-danger';
                } else {
                    listItem.className = 'text-warning';
                }
                
                messagesList.appendChild(listItem);
            });
            
            messagesCell.appendChild(messagesList);
        }
        
        row.appendChild(messagesCell);
        tableBody.appendChild(row);
    });

    previewSection.style.display = 'block';
}

function filterPreview() {
    const showErrorsOnly = document.getElementById('showErrors').checked;
    const rows = document.querySelectorAll('#previewTableBody tr');
    let visibleCount = 0;

    rows.forEach(row => {
        if (showErrorsOnly) {
            if (row.classList.contains('error-row')) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        } else {
            row.style.display = '';
            visibleCount++;
        }
    });

    document.getElementById('previewCount').textContent = visibleCount;
}

function downloadTemplate() {
    const templateData = [
        {
            marca: 'Toyota',
            modelo: 'Corolla',
            ano: 2020,
            tipo: 'carro',
            valor_venda: 85000,
            valor_compra: 75000,
            cor: 'Prata',
            combustivel: 'FLEX',
            km: 45000,
            placa: 'ABC1234',
            status: 'NAO VENDIDO',
            categoria: 'Sedan',
            tipo: 'carro',
            comentario: 'Veículo em excelente estado'
        },
        {
            marca: 'Honda',
            modelo: 'Civic',
            ano: 2019,
            tipo: 'carro',
            valor_venda: 75000,
            valor_compra: '70000',
            cor: 'Branco',
            combustivel: 'GASOLINA',
            km: 30000,
            placa: 'XYZ5678',
            status: 'NAO VENDIDO',
            categoria: 'Sedan',
            tipo: 'carro',
            comentario: ''
        }
    ];

    const worksheet = XLSX.utils.json_to_sheet(templateData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Veículos');

    // Adicionar comentários aos cabeçalhos
    const headerComments = {
        'A1': 'Campo obrigatório - Marca do veículo',
        'B1': 'Campo obrigatório - Modelo do veículo',
        'C1': 'Campo obrigatório - Ano do veículo',
        'D1': 'Campo obrigatório - Valor de venda',
        'E1': 'Campo opcional - Valor de compra',
        'F1': 'Campo opcional - Cor do veículo',
        'G1': 'Campo opcional - Tipo de combustível (GASOLINA, ETANOL, FLEX, DIESEL, GNV, ELETRICO, HIBRIDO)',
        'H1': 'Campo opcional - Quilometragem',
        'I1': 'Campo opcional - Placa do veículo',
        'J1': 'Campo opcional - Status (DISPONIVEL, RESERVADO, VENDIDO)',
        'K1': 'Campo opcional - Categoria do veículo',
        'L1': 'Campo opcional - Tipo (carro, moto)',
        'M1': 'Campo opcional - Comentários adicionais'
    };

    // Salvar arquivo
    XLSX.writeFile(workbook, 'modelo_veiculos.xlsx');
}

async function processFile() {
    if (!currentFile || validationResults.length === 0) {
        return;
    }

    const validRecords = validationResults.filter(v => v.status === 'success' || v.status === 'warning');
    
    if (validRecords.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Nenhum registro válido',
            text: 'Corrija os erros antes de processar o arquivo'
        });
        return;
    }

    const result = await Swal.fire({
        title: 'Confirmar processamento',
        html: `
            <div class="text-start">
                <p><strong>Resumo do processamento:</strong></p>
                <ul>
                    <li>Total de registros: ${validationResults.length}</li>
                    <li>Registros válidos: ${validRecords.length}</li>
                    <li>Registros com erro: ${validationResults.filter(v => v.status === 'error').length}</li>
                </ul>
                <p class="text-muted">Os registros com erro serão ignorados.</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Processar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#28a745'
    });

    if (result.isConfirmed) {
        await processRecords(validRecords);
    }
}

async function processRecords(records) {
    const progressContainer = document.querySelector('.progress-container');
    const progressBar = document.querySelector('.progress-bar');
    const progressText = document.querySelector('.progress-container small');
    
    progressContainer.style.display = 'block';
    document.getElementById('btnProcessFile').disabled = true;

    let processed = 0;
    const total = records.length;

    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/uploads/importar_veiculos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(records.map(r => r.row))
        });
        
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Erro na importação');
        }

        processed = records.length;
        progressBar.style.width = '100%';
        progressBar.textContent = '100%';
        progressText.textContent = `Processando ${processed} de ${total} registros...`;
        
        await Swal.fire({
            icon: 'success',
            title: 'Processamento concluído!',
            text: `${processed} veículos foram importados com sucesso.`,
            confirmButtonText: 'OK'
        });

        // Limpar dados após sucesso
        removeFile();

    } catch (error) {
        console.error('Erro no processamento:', error);
        await Swal.fire({
            icon: 'error',
            title: 'Erro no processamento',
            text: 'Ocorreu um erro ao processar os dados. Tente novamente.',
            confirmButtonText: 'OK'
        });
    } finally {
        progressContainer.style.display = 'none';
        document.getElementById('btnProcessFile').disabled = false;
    }
}

// Logout functionality
document.getElementById('logout-button')?.addEventListener('click', function() {
    Swal.fire({
        title: 'Confirmar saída',
        text: 'Você tem certeza que deseja sair?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sair',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc3545'
    }).then((result) => {
        if (result.isConfirmed) {
            // Implementar logout
            window.location.href = '/login';
        }
    });
});

// Tratamento de erros globais
window.addEventListener('error', function(e) {
    console.error('Erro global:', e);
    Swal.fire({
        icon: 'error',
        title: 'Erro inesperado',
        text: 'Ocorreu um erro inesperado. Recarregue a página e tente novamente.',
        confirmButtonText: 'OK'
    });
});

// Prevenir perda de dados
window.addEventListener('beforeunload', function(e) {
    if (currentFile && previewData.length > 0) {
        e.preventDefault();
        e.returnValue = 'Você tem dados não salvos. Tem certeza que deseja sair?';
    }
});
