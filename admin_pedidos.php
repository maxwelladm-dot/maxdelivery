<?php
include 'includes/db_config.php';

// Lógica de Back-End: Atualizar o status do pedido para 'Entregue'
if (isset($_GET['acao']) && $_GET['acao'] == 'entregar') {
    // intval protege contra injeção de SQL na URL
    $id_pedido = intval($_GET['id']);
    
    // Comando UPDATE: A essência do "U" no CRUD
    $sql_update = "UPDATE pedidos SET status = 'Entregue' WHERE id = $id_pedido";
    
    if ($conn->query($sql_update)) {
        // Redireciona para limpar a URL
        header("Location: admin_pedidos.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Restaurante - MaxDelivery</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; padding: 20px; text-align: center; }
        .admin-container { background: white; max-width: 900px; margin: 0 auto; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: left; }
        h2 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .status-pendente { color: #e67e22; font-weight: bold; background: #fdf2e9; padding: 5px 10px; border-radius: 15px; display: inline-block;}
        .status-entregue { color: #27ae60; font-weight: bold; background: #e9f7ef; padding: 5px 10px; border-radius: 15px; display: inline-block;}
        .btn-acao { background-color: #3498db; color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px; transition: 0.3s;}
        .btn-acao:hover { background-color: #2980b9; }
        .btn-menu { display: inline-block; margin-top: 20px; color: #555; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="admin-container">
        <h2>Gestão de Pedidos 👨‍🍳</h2>
        <p>Acompanhe os pedidos em tempo real e atualize o status para os clientes.</p>

        <table>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Endereço</th>
                <th>Total</th>
                <th>Status</th>
                <th>Ação</th>
            </tr>

            <?php
            // Busca os pedidos do mais recente para o mais antigo
            $sql = "SELECT * FROM pedidos ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>#" . $row['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['nome_cliente']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['endereco']) . "</td>";
                    echo "<td>R$ " . number_format($row['total'], 2, ',', '.') . "</td>";
                    
                    // Formatação visual do status
                    if ($row['status'] == 'Pendente') {
                        echo "<td><span class='status-pendente'>⏳ Pendente</span></td>";
                        // Botão para marcar como entregue
                        echo "<td><a href='admin_pedidos.php?acao=entregar&id=" . $row['id'] . "' class='btn-acao'>Marcar Entregue ✔️</a></td>";
                    } else {
                        echo "<td><span class='status-entregue'>✅ Entregue</span></td>";
                        echo "<td><span style='color: #999;'>Finalizado</span></td>";
                    }
                    
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center;'>Nenhum pedido recebido ainda.</td></tr>";
            }
            ?>
        </table>

        <br>
        <a href="cadastro_produto.php" class="btn-menu">➕ Cadastrar Novos Lanches</a> | 
        <a href="index.php" class="btn-menu">🏠 Ver Cardápio (Cliente)</a>
    </div>

</body>
</html>