<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

$filtro = $_GET['filtro'] ?? 'week'; // valor padrão: 'week'

try {
    switch ($filtro) {
        case 'all':
            $sql = "SELECT id, nome_evento, data, hora, comentario FROM eventos ORDER BY data ASC, hora ASC";
            break;
        case 'year':
            $sql = "SELECT id, nome_evento, data, hora, comentario FROM eventos WHERE YEAR(data) = YEAR(CURDATE()) ORDER BY data ASC, hora ASC";
            break;
        case 'month':
            $sql = "SELECT id, nome_evento, data, hora, comentario FROM eventos WHERE MONTH(data) = MONTH(CURDATE()) AND YEAR(data) = YEAR(CURDATE()) ORDER BY data ASC, hora ASC";
            break;
        case 'today':
            $sql = "SELECT id, nome_evento, data, hora, comentario FROM eventos WHERE data = CURDATE() ORDER BY hora ASC";
            break;
        case 'week':
        default:
            $sql = "
                SELECT id, nome_evento, data, hora, comentario
                FROM eventos
                WHERE data BETWEEN DATE_SUB(CURDATE(), INTERVAL (WEEKDAY(CURDATE())) DAY)
                              AND DATE_ADD(CURDATE(), INTERVAL (6 - WEEKDAY(CURDATE())) DAY)
                ORDER BY data ASC, hora ASC
            ";
            break;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'dados' => $eventos
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Erro ao carregar eventos: ' . $e->getMessage()
    ]);
}
