<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

try {
    $query = $pdo->prepare("
        SELECT 
            u.id,
            u.nome,
            u.email,
            u.telefone,
            u.departamento,
            u.status,
            u.foto,
            u.id_endereco,
            u.tempo_empresa,
            e.rua,
            e.numero,
            e.referencia,
            e.cep,
            e.bairro,
            e.cidade,
            e.uf
        FROM usuario u
        LEFT JOIN endereco e ON u.id_endereco = e.id
    ");

    $query->execute();
    $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

    $funcionarios = [];

    foreach ($usuarios as $usuario) {
        // Definir cargo automaticamente
        $cargo = '';
        if (strtolower($usuario['departamento']) === 'vendas') {
            $cargo = 'Desenvolvedor';
        } else if (strtolower($usuario['departamento']) === 'administração') {
            $cargo = 'Administrador';
        } else {
            $cargo = 'Outro';
        }

        // Montar endereço considerando todos os campos
        $partesEndereco = [];

        if (!empty($usuario['rua'])) {
            $parte = $usuario['rua'];
            if (!empty($usuario['numero'])) {
                $parte .= ", {$usuario['numero']}";
            }
            if (!empty($usuario['referencia'])) {
                $parte .= " ({$usuario['referencia']})";
            }
            $partesEndereco[] = $parte;
        }

        if (!empty($usuario['bairro'])) {
            $partesEndereco[] = $usuario['bairro'];
        }

        if (!empty($usuario['cidade']) || !empty($usuario['uf'])) {
            $cidadeUf = trim("{$usuario['cidade']}/{$usuario['uf']}", '/');
            $partesEndereco[] = $cidadeUf;
        }

        if (!empty($usuario['cep'])) {
            $cepFormatado = substr($usuario['cep'], 0, 5) . "-" . substr($usuario['cep'], 5);
            $partesEndereco[] = "CEP: $cepFormatado";
        }

        if (count($partesEndereco) > 0) {
            $endereco = implode(' - ', $partesEndereco);
        } else {
            $endereco = 'Endereço não informado';
        }

        // Normalizar status
        $status = strtolower($usuario['status']);
        if (!in_array($status, ['ativo', 'ferias', 'licenca'])) {
            $status = 'ativo';
        }

        $funcionarios[] = [
            'id' => intval($usuario['id']),
            'nome' => $usuario['nome'],
            'email' => $usuario['email'],
            'telefone' => $usuario['telefone'],
            'cargo' => $cargo,
            'departamento' => $usuario['departamento'],
            'tempo_empresa' => $usuario['tempo_empresa'],
            'status' => $status,
            'foto' => $usuario['foto'] ?? 'https://via.placeholder.com/150',  // Imagem default
            'endereco' => $endereco,
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $funcionarios
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar funcionários: ' . $e->getMessage()
    ]);
}
?>
