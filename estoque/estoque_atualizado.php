<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque - MyGestor</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-disponivel {
            background-color: #d4edda;
            color: #155724;
        }
        .status-vendido {
            background-color: #f8d7da;
            color: #721c24;
        }
        .btn-action {
            padding: 4px 8px;
            font-size: 12px;
        }
        .chart-container {
            position: relative;
            height: 300px;
            margin: 20px 0;
        }
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }
        .info-box {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h1 class="mt-4 mb-4">Estoque de Veículos</h1>
                
                <div class="info-box">
                    <h5><i class="fas fa-info-circle"></i> Informações</h5>
                    <p><strong>Estrutura Reorganizada:</strong> Todos os endpoints de estoque agora estão em <code>/back/estoque/</code></p>
                    <p><strong>Endpoints Disponíveis:</strong></p>
                    <ul>
                        <li><code>/back/estoque/get_estoque_data.php</code> - Dados principais</li>
                        <li><code>/back/estoque/delete_veiculo.php</code> - Deletar veículo</li>
                        <li><code>/back/estoque/save_veiculo.php</code> - Salvar veículo</li>
                        <li><code>/back/estoque/get_veiculo_detalhes.php</code> - Detalhes do veículo</li>
                    </ul>
                </div>
                
                <!-- Estatísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total de Veículos</h5>
                                <h3 id="totalVeiculos">0</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Disponíveis</h5>
                                <h3 id="disponiveis">0</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">Vendidos</h5>
                                <h3 id="vendidos">0</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Valor Total</h5>
                                <h3 id="valorTotal">R$ 0,00</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráficos -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Distribuição por Tipo</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="tipoVeiculosChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Valor por Marca</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="valorMarcaChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabela de Veículos -->
                <div class="card">
                    <div class="card-header">
                        <h5>Lista de Veículos</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Veículo</th>
                                        <th>Modelo</th>
                                        <th>Ano</th>
                                        <th>KM</th>
                                        <th>Valor Compra</th>
                                        <th>Valor Venda</th>
                                        <th>Status</th>
                                        <th>Tempo Estoque</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="estoqueTable">
                                    <tr>
                                        <td colspan="9" class="loading">
                                            <i class="fas fa-spinner fa-spin"></i> Carregando...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="estoque_atualizado.js"></script>
</body>
</html>
