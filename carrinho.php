<?php
// Inicia a sessão para o servidor "lembrar" do carrinho
session_start();
include 'includes/db_config.php';

// Se o carrinho ainda não existir na memória, cria um carrinho vazio
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = array();
}

// LÓGICA 1: ADICIONAR PRODUTO AO CARRINHO
if (isset($_GET['acao']) && $_GET['acao'] == 'add') {
    // intval garante que a URL só envie números inteiros (Segurança)
    $id_produto = intval($_GET['id']);
    
    // Se o lanche já estiver no carrinho, soma +1 na quantidade
    if (isset($_SESSION['carrinho'][$id_produto])) {
        $_SESSION['carrinho'][$id_produto] += 1;
    } else {
        // Se for o primeiro lanche desse tipo, quantidade = 1
        $_SESSION['carrinho'][$id_produto] = 1; 
    }
    // Redireciona para limpar a URL e não adicionar de novo se o usuário atualizar a página
    header("Location: carrinho.php"); 
    exit;
}

// LÓGICA 2: ESVAZIAR CARRINHO
if (isset($_GET['acao']) && $_GET['acao'] == 'limpar') {
    unset($_SESSION['carrinho']);
    header("Location: carrinho.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu Carrinho - MaxDelivery</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4; padding: 20px; text-align: center; }
        .carrinho-container { background: white; max-width: 600px; margin: 0 auto; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: left; }
        h2 { color: #333; margin-top: 0; text-align: center;}
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #f9f9f9; color: #555; }
        .total { font-size: 22px; font-weight: bold; color: #27ae60; text-align: right; padding-top: 10px;}
        .btn { padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; transition: 0.3s; color: white;}
        .btn-voltar { background-color: #3498db; }
        .btn-voltar:hover { background-color: #2980b9; }
        .btn-limpar { background-color: #e74c3c; margin-right: 10px;}
        .btn-limpar:hover { background-color: #c0392b; }
        .btn-finalizar { background-color: #2ecc71; display: block; text-align: center; margin-top: 20px; padding: 15px; font-size: 18px; }
        .btn-finalizar:hover { background-color: #27ae60; }
    </style>
</head>
<body>

    <div class="carrinho-container">
        <h2>Seu Pedido 🛒</h2>
        
        <?php
        // LÓGICA 3: MOSTRAR OS ITENS NA TELA
        if (empty($_SESSION['carrinho'])) {
            echo "<p style='text-align:center; color:#777;'>Você ainda não adicionou nenhum lanche.</p>";
        } else {
            echo "<table>";
            echo "<tr><th>Produto</th><th>Qtd</th><th>Subtotal</th></tr>";
            $total_geral = 0;

            // O PHP vai varrer a sessão e consultar o banco para pegar o nome e preço atuais
            foreach ($_SESSION['carrinho'] as $id => $qtd) {
                // Como o $id veio da sessão protegida pelo intval lá em cima, está seguro
                $sql = "SELECT nome, preco FROM produtos WHERE id = $id";
                $result = $conn->query($sql);
                
                if ($row = $result->fetch_assoc()) {
                    $subtotal = $row['preco'] * $qtd;
                    $total_geral += $subtotal; // Vai somando o valor final
                    
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                    echo "<td>" . $qtd . "</td>";
                    echo "<td>R$ " . number_format($subtotal, 2, ',', '.') . "</td>";
                    echo "</tr>";
                }
            }
            echo "</table>";
            echo "<p class='total'>Total a pagar: R$ " . number_format($total_geral, 2, ',', '.') . "</p>";
            
            // Botão de Esvaziar o Carrinho
            echo "<div style='text-align: right;'>";
            echo "<a href='carrinho.php?acao=limpar' class='btn btn-limpar'>🗑️ Esvaziar</a>";
            echo "</div>";
        }
        ?>

        <br>
        <a href="index.php" class='btn btn-voltar'>⬅️ Voltar ao Cardápio</a>
        
        <?php if (!empty($_SESSION['carrinho'])) { ?>
           <a href="finalizar.php" class='btn btn-finalizar'>Finalizar Pedido ✅</a>
        <?php } ?>
    </div>

</body>
</html>