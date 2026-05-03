<?php
/**
 * Script para salvamento de clientes
 * Recebe dados via POST, valida, e salva no banco de dados
 */
require_once '../conexao.php'; // Inclui conexão PDO

// Definir cabeçalho para resposta JSON
header('Content-Type: application/json');

/**
 * Função para sanitizar dados de entrada
 * @param string $data Dados a serem sanitizados
 * @return string Dados sanitizados
 */
function sanitizar($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

try {
    // Validar campos obrigatórios
    if (empty($_POST['nome']) || empty($_POST['cpf'])) {
        throw new Exception("Nome e CPF são campos obrigatórios");
    }

    // Coletar e sanitizar dados do formulário
    $nome = sanitizar($_POST['nome']);
    $rg = !empty($_POST['rg']) ? sanitizar($_POST['rg']) : null;
    $cpf = preg_replace('/[^0-9]/', '', sanitizar($_POST['cpf'])); // Remove formatação
    $email = !empty($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : null;
    $numero = !empty($_POST['numero']) ? preg_replace('/[^0-9]/', '', sanitizar($_POST['numero'])) : null;
    $avaliacao = !empty($_POST['avaliacao']) ? intval($_POST['avaliacao']) : null;
    $como_conheceu = !empty($_POST['como_conheceu']) ? sanitizar($_POST['como_conheceu']) : null;
    $id_criptografado = !empty($_POST['id_cliente']) ? sanitizar($_POST['id_cliente']) : null;
    
    // Capturar a data de cadastro do campo oculto ou gerar uma nova
    if (!empty($_POST['data_cadastro']) && preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $_POST['data_cadastro'])) {
        $data_cadastro = $_POST['data_cadastro'];
    } else {
        // Se não foi enviada ou está no formato errado, usar a data e hora atual do servidor
        $data_cadastro = date('Y-m-d H:i:s');
    }

    // Validação adicional de CPF
    if (!empty($cpf) && strlen($cpf) != 11) {
        throw new Exception("CPF inválido. Por favor, forneça um CPF válido.");
    }

    // Validação de email
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Email inválido. Por favor, forneça um email válido.");
    }

    // Sanitizar dados de endereço
    $rua = !empty($_POST['rua']) ? sanitizar($_POST['rua']) : '';
    $bairro = !empty($_POST['bairro']) ? sanitizar($_POST['bairro']) : '';
    $numero_endereco = !empty($_POST['numero_endereco']) ? sanitizar($_POST['numero_endereco']) : '';
    $cidade = !empty($_POST['cidade']) ? sanitizar($_POST['cidade']) : '';
    $estado = !empty($_POST['estado']) ? sanitizar($_POST['estado']) : '';
    $cep = !empty($_POST['cep']) ? preg_replace('/[^0-9]/', '', sanitizar($_POST['cep'])) : null;

    // Iniciar transação para garantir integridade dos dados
    $pdo->beginTransaction();
    
    $id_endereco = null;

    // Verifica se todos os campos de endereço estão preenchidos
    if (!empty($rua) && !empty($bairro) && !empty($cidade) && !empty($estado)) {
        // Preparar referência do endereço
        $referencia = "$cidade - $estado";
        
        // Inserir endereço
        $stmtEndereco = $pdo->prepare(
            "INSERT INTO endereco (rua, bairro, numero, referencia, cep) 
             VALUES (:rua, :bairro, :numero, :referencia, :cep)"
        );
        
        $stmtEndereco->bindParam(':rua', $rua);
        $stmtEndereco->bindParam(':bairro', $bairro);
        $stmtEndereco->bindParam(':numero', $numero_endereco);
        $stmtEndereco->bindParam(':referencia', $referencia);
        $stmtEndereco->bindParam(':cep', $cep);
        $stmtEndereco->execute();
        
        $id_endereco = $pdo->lastInsertId();
    }

    // Preparar e executar inserção de cliente
    $stmtCliente = $pdo->prepare(
        "INSERT INTO clientes 
         (nome, rg, cpf, email, numero, id_endereco, avaliacao, como_conheceu, data_cadastro) 
         VALUES 
         (:nome, :rg, :cpf, :email, :numero, :id_endereco, :avaliacao, :como_conheceu, :data_cadastro)"
    );
    
    $stmtCliente->bindParam(':nome', $nome);
    $stmtCliente->bindParam(':rg', $rg);
    $stmtCliente->bindParam(':cpf', $cpf);
    $stmtCliente->bindParam(':email', $email);
    $stmtCliente->bindParam(':numero', $numero);
    $stmtCliente->bindParam(':id_endereco', $id_endereco);
    $stmtCliente->bindParam(':avaliacao', $avaliacao);
    $stmtCliente->bindParam(':como_conheceu', $como_conheceu);
    $stmtCliente->bindParam(':data_cadastro', $data_cadastro);
    
    $stmtCliente->execute();
    
    // Obter ID do cliente para possível uso futuro
    $id_cliente = $pdo->lastInsertId();
    
    // Se não foi fornecido um ID criptografado, criar um
    if (empty($id_criptografado)) {
        $id_criptografado = base64_encode($id_cliente);
    }
    
    // Confirmar transação
    $pdo->commit();

    // Resposta de sucesso sem redirecionamento
    echo json_encode([
        'status' => 'success',
        'message' => 'Cliente cadastrado com sucesso.',
        // Removido o redirect
        'id_cliente' => $id_criptografado // Opcional: pode ser útil para o front-end
    ]);
    exit;
    
} catch (PDOException $e) {
    // Reverter transação em caso de erro de banco de dados
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Registrar erro detalhado
    registrarErro($e, $_POST);
    
    // Resposta de erro
    echo json_encode([
        'status' => 'error', 
        'message' => 'Erro ao cadastrar cliente no banco de dados. O erro foi registrado.'
    ]);
    
} catch (Exception $e) {
    // Reverter transação em caso de erro de validação
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Resposta de erro de validação
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    
} finally {
    // Garantir que a conexão está disponível para próximas requisições
    $pdo = null;
}

/**
 * Função para registrar erros em arquivo de log
 * @param Exception $e Exceção capturada
 * @param array $dados Dados que estavam sendo processados
 */
function registrarErro($e, $dados) {
    // Criação do diretório de log se não existir
    $logDir = __DIR__ . '/logs';
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }

    // Nome do arquivo de log com data
    $logFile = $logDir . '/erro_clientes_' . date('Y-m') . '.log';

    // Monta a mensagem de erro
    $erroMensagem = "[" . date('Y-m-d H:i:s') . "] Erro ao cadastrar cliente: " . $e->getMessage() . "\n";
    $erroMensagem .= "Arquivo: " . $e->getFile() . " na linha " . $e->getLine() . "\n";
    $erroMensagem .= "Dados enviados: " . json_encode($dados) . "\n";
    $erroMensagem .= "Trace: " . $e->getTraceAsString() . "\n\n";

    // Escreve no arquivo de log
    file_put_contents($logFile, $erroMensagem, FILE_APPEND);
}
