<?php
session_start();
include 'includes/db_config.php';

// Se o carrinho estiver vazio, manda o cliente de volta para o cardápio
if (empty($_SESSION['carrinho'])) {
    header("Location: index.php");
    exit;
}

// 1. Recalcula o total do pedido por segurança (Back-End não confia no Front-End)
$total_geral = 0;
foreach ($_SESSION['carrinho'] as $id => $qtd) {
    $sql = "SELECT preco FROM produtos WHERE id = $id";
    $result = $conn->query($sql);
    if ($row = $result->fetch_assoc()) {
        $total_geral += $row['preco'] * $qtd;
    }
}

// 2. Se o cliente preencheu os dados de entrega e clicou em "Confirmar"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_cliente = $_POST['nome_cliente'];
    $endereco = $_POST['endereco'];

    // 3. Salva no Banco de Dados com segurança (Prepared Statements)
    $sql_insert = "INSERT INTO pedidos (nome_cliente, endereco, total) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("ssd", $nome_cliente, $endereco, $total_geral);

    if ($stmt->execute()) {
        // Pedido salvo! Limpa a memória do carrinho
        unset($_SESSION['carrinho']);
        $sucesso = true;
    } else {
        $erro = "Erro ao salvar pedido: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido - MaxDelivery</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; padding: 20px; text-align: center; }
        .checkout-container { background: white; max-width: 500px; margin: 0 auto; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: left; }
        h2 { color: #333; text-align: center; }
        .total-destaque { font-size: 24px; color: #27ae60; font-weight: bold; text-align: center; margin-bottom: 20px; padding: 10px; background: #e8f8f5; border-radius: 5px;}
        label { font-weight: bold; color: #555; display: block; margin-top: 15px; }
        input, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-confirmar { width: 100%; padding: 15px; margin-top: 20px; background-color: #2ecc71; color: white; border: none; border-radius: 5px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-confirmar:hover { background-color: #27ae60; }
        .btn-voltar { display: block; text-align: center; margin-top: 15px; color: #3498db; text-decoration: none; font-weight: bold; }
        .mensagem-sucesso { text-align: center; color: #155724; background-color: #d4edda; padding: 20px; border-radius: 5px; font-size: 18px; font-weight: bold;}
    </style>
</head>
<body>

    <div class="checkout-container">
        
        <?php if (isset($sucesso)): ?>
            <div class="mensagem-sucesso">
                ✅ Pedido Recebido com Sucesso!<br>
                <span style="font-size: 14px; color: #333; font-weight: normal;">O restaurante já está preparando seu lanche.</span>
            </div>
            <a href="index.php" class="btn-voltar">Fazer um novo pedido</a>
        
        <?php else: ?>
            <h2>Detalhes da Entrega 🛵</h2>
            <div class="total-destaque">Total a Pagar: R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></div>

            <?php if(isset($erro)) echo "<p style='color: red;'>$erro</p>"; ?>

            <form action="finalizar.php" method="POST">
                <label for="nome_cliente">Seu Nome:</label>
                <input type="text" id="nome_cliente" name="nome_cliente" required placeholder="Ex: João Silva">

                <label for="endereco">Endereço Completo:</label>
                <textarea id="endereco" name="endereco" rows="3" required placeholder="Rua, Número, Bairro, Ponto de Referência"></textarea>

                <button type="submit" class="btn-confirmar">Confirmar Pedido</button>
            </form>
            <a href="carrinho.php" class="btn-voltar">⬅️ Voltar ao Carrinho</a>
        <?php endif; ?>

    </div>

</body>
</html>