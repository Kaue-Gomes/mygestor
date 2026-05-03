<?php
require_once '../../conexao.php';
require_once 'filtros_util.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;

require __DIR__ . '/../../../vendor/autoload.php';



$dados = json_decode(file_get_contents("php://input"), true);

$formato = $dados['formato'] ?? 'pdf'; // pdf, xls, csv, json
$filtros = construirFiltros($dados);
$where = $filtros['whereAtual'];
$params = $filtros['paramsAtual'];

$query = "
    SELECT 
        v.data_venda,
        v.valor AS valor_venda,
        v.status,
        c.nome AS clientes,
        f.nome AS vendedor,
        ve.modelo,
        ve.valor_compra,
        (v.valor - ve.valor_compra) AS lucro,
        ROUND(((v.valor - ve.valor_compra) / v.valor) * 100, 1) AS margem
    FROM vendas v
    INNER JOIN clientes c ON c.id = v.id_cliente
    INNER JOIN usuario f ON f.id = v.id_vendedor
    INNER JOIN veiculo ve ON ve.id = v.id_veiculo
    $where
";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($formato === 'json') {
    header('Content-Type: application/json');
    echo json_encode($result);
    exit;
}

if ($formato === 'xls' || $formato === 'csv') {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Cabeçalhos
    $headers = ['Data', 'Veículo', 'Cliente', 'Vendedor', 'Valor Venda', 'Valor Compra', 'Lucro', 'Margem (%)', 'Status'];
    $sheet->fromArray($headers, null, 'A1');

    // Dados
    $row = 2;
    foreach ($result as $linha) {
        $sheet->fromArray([
            $linha['data_venda'],
            $linha['modelo'],
            $linha['clientes'],
            $linha['vendedor'],
            $linha['valor_venda'],
            $linha['valor_compra'],
            $linha['lucro'],
            $linha['margem'],
            $linha['status']
        ], null, 'A' . $row++);
    }

    if ($formato === 'xls') {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="relatorio_vendas.xlsx"');
        $writer = new Xlsx($spreadsheet);
    } else {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="relatorio_vendas.csv"');
        $writer = new Csv($spreadsheet);
    }

    $writer->save('php://output');
    exit;
}

if ($formato === 'pdf') {
    $html = "<h2 style='text-align:center;'>Relatório de Vendas</h2><table border='1' cellpadding='5' cellspacing='0' width='100%'>";
    $html .= "<thead><tr>
        <th>Data</th><th>Veículo</th><th>Cliente</th><th>Vendedor</th>
        <th>Valor Venda</th><th>Valor Compra</th><th>Lucro</th><th>Margem (%)</th><th>Status</th>
    </tr></thead><tbody>";

    foreach ($result as $linha) {
        $html .= "<tr>
            <td>{$linha['data_venda']}</td>
            <td>{$linha['modelo']}</td>
            <td>{$linha['clientes']}</td>
            <td>{$linha['vendedor']}</td>
            <td>R$ {$linha['valor_venda']}</td>
            <td>R$ {$linha['valor_compra']}</td>
            <td>R$ {$linha['lucro']}</td>
            <td>{$linha['margem']}%</td>
            <td>{$linha['status']}</td>
        </tr>";
    }

    $html .= "</tbody></table>";

    $options = new Options();
    $options->setChroot(__DIR__);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream('relatorio_vendas.pdf', ['Attachment' => true]);
    exit;
}

echo json_encode(['erro' => 'Formato inválido']);
