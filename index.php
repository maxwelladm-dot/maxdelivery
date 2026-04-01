<?php
// 1. Inicia a sessão no topo para o carrinho lateral funcionar
session_start();
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = array();
}

include 'includes/db_config.php';

// Lógica para adicionar ao carrinho sem sair da página inicial
if (isset($_GET['acao']) && $_GET['acao'] == 'add') {
    $id_produto = intval($_GET['id']);
    if (isset($_SESSION['carrinho'][$id_produto])) {
        $_SESSION['carrinho'][$id_produto] += 1;
    } else {
        $_SESSION['carrinho'][$id_produto] = 1;
    }
    header("Location: index.php"); // Limpa a URL e atualiza a tela
    exit;
}

// Lógica para esvaziar o carrinho
if (isset($_GET['acao']) && $_GET['acao'] == 'limpar') {
    unset($_SESSION['carrinho']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaxDelivery - O Melhor Sabor</title>
    <style>
        /* RESET E FONTES */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f7f7f7; color: #3e3e3e; display: flex; flex-direction: column; min-height: 100vh; }
        
        /* CABEÇALHO */
        .header { background-color: #ea1d2c; color: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header h1 { font-size: 24px; margin: 0; font-weight: 700; letter-spacing: -0.5px; }
        .nav-links a { color: white; text-decoration: none; margin-left: 20px; font-weight: 600; font-size: 14px; }
        .nav-links a:hover { text-decoration: underline; }

        /* BANNER PROMOCIONAL */
        .banner { background: linear-gradient(135deg, #ea1d2c 0%, #ff4b58 100%); color: white; padding: 40px 20px; text-align: center; margin-bottom: 20px; }
        .banner h2 { font-size: 32px; margin-bottom: 10px; }
        .banner p { font-size: 16px; opacity: 0.9; }

        /* LAYOUT PRINCIPAL (GRID) */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px 40px 20px; display: flex; gap: 30px; flex: 1; }
        .conteudo-esquerdo { flex: 1; }
        
        /* SIDEBAR (CARRINHO LATERAL) */
        .carrinho-lateral { width: 350px; background: white; border-radius: 8px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: sticky; top: 90px; height: fit-content; border: 1px solid #eaeaea; }
        .carrinho-lateral h3 { border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; color: #333; }
        .item-carrinho { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; border-bottom: 1px dashed #eee; padding-bottom: 10px; }
        .total-carrinho { font-size: 18px; font-weight: bold; color: #ea1d2c; text-align: right; margin-top: 15px; padding-top: 10px; }
        .btn-finalizar { background: #ea1d2c; color: white; display: block; text-align: center; padding: 12px; border-radius: 6px; text-decoration: none; font-weight: bold; margin-top: 20px; transition: 0.2s; }
        .btn-finalizar:hover { background: #cc1825; }
        .btn-limpar { display: block; text-align: center; color: #999; text-decoration: none; font-size: 12px; margin-top: 10px; }
        .btn-limpar:hover { color: #ea1d2c; text-decoration: underline; }

        /* CARDS DO CARDÁPIO */
        .titulo-sessao { font-size: 20px; font-weight: bold; margin-bottom: 20px; color: #333; }
        .cardapio-lista { display: flex; flex-direction: column; gap: 15px; }
        .produto-card { background: white; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); display: flex; padding: 15px; text-decoration: none; color: inherit; transition: 0.2s; position: relative; border: 1px solid #f0f0f0; }
        .produto-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.12); transform: translateY(-2px); border-color: #ea1d2c; }
        
        .produto-imagem-container { width: 120px; height: 120px; flex-shrink: 0; border-radius: 6px; overflow: hidden; background-color: #f4f4f4; display: flex; align-items: center; justify-content: center; }
        .produto-imagem { width: 100%; height: 100%; object-fit: cover; }
        .sem-foto { color: #a6a6a6; font-size: 12px; }

        .produto-info { margin-left: 20px; display: flex; flex-direction: column; justify-content: center; flex-grow: 1; padding-right: 40px; }
        .produto-titulo { font-size: 18px; font-weight: 600; margin-bottom: 8px; color: #333; }
        .produto-desc { font-size: 14px; color: #717171; margin-bottom: 10px; line-height: 1.4; }
        .produto-preco { font-size: 16px; font-weight: bold; color: #27ae60; }

        .btn-add { position: absolute; bottom: 20px; right: 20px; background: #ea1d2c; color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: bold; text-decoration: none; transition: 0.2s; box-shadow: 0 2px 5px rgba(234, 29, 44, 0.4); }
        .btn-add:hover { background: #cc1825; transform: scale(1.1); }

        /* RODAPÉ (FOOTER) */
        .footer { background-color: #222; color: #aaa; text-align: center; padding: 30px 20px; margin-top: auto; font-size: 14px; }
        .footer strong { color: white; }
        .footer-links { margin-top: 15px; }
        .footer-links a { color: #aaa; text-decoration: none; margin: 0 10px; }
        .footer-links a:hover { color: white; }

        /* RESPONSIVIDADE PARA CELULAR */
        @media (max-width: 850px) {
            .container { flex-direction: column; }
            .carrinho-lateral { width: 100%; position: static; margin-bottom: 30px; }
            .produto-card { flex-direction: column; padding: 10px; }
            .produto-imagem-container { width: 100%; height: 180px; margin-bottom: 15px; }
            .produto-info { margin-left: 0; padding-right: 0; }
            .btn-add { bottom: 10px; right: 10px; }
        }
    </style>
</head>
<body>

    <header class="header">
        <h1>MaxDelivery</h1>
        <div class="nav-links">
            <a href="#">Início</a>
            <a href="cadastro_produto.php">Painel Admin</a>
        </div>
    </header>

    <div class="banner">
        <h2>Matou a fome, salvou o dia! 🍔🍟</h2>
        <p>Os melhores lanches artesanais da cidade com entrega rápida.</p>
    </div>

    <div class="container">
        
        <div class="conteudo-esquerdo">
            <h2 class="titulo-sessao">Destaques do Cardápio</h2>
            <div class="cardapio-lista">
                <?php
                $sql = "SELECT * FROM produtos ORDER BY id DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<div class='produto-card'>";
                        
                        echo "<div class='produto-imagem-container'>";
                        if (!empty($row['imagem'])) {
                            echo "<img src='" . htmlspecialchars($row['imagem']) . "' alt='" . htmlspecialchars($row['nome']) . "' class='produto-imagem'>";
                        } else {
                            echo "<div class='sem-foto'>Sem Foto 📷</div>";
                        }
                        echo "</div>";
                        
                        echo "<div class='produto-info'>";
                        echo "<div class='produto-titulo'>" . htmlspecialchars($row['nome']) . "</div>";
                        echo "<div class='produto-desc'>" . htmlspecialchars($row['descricao']) . "</div>";
                        echo "<div class='produto-preco'>R$ " . number_format($row['preco'], 2, ',', '.') . "</div>";
                        echo "</div>";
                        
                        // O botão de adicionar agora recarrega a própria página e joga no carrinho lateral
                        echo "<a href='index.php?acao=add&id=" . $row['id'] . "' class='btn-add' title='Adicionar'>+</a>";
                        
                        echo "</div>";
                    }
                } else {
                    echo "<p style='color: #717171;'>O cardápio está vazio no momento.</p>";
                }
                ?>
            </div>
        </div>

        <div class="carrinho-lateral">
            <h3>Seu Pedido 🛒</h3>
            <?php
            if (empty($_SESSION['carrinho'])) {
                echo "<p style='color: #999; font-size: 14px; text-align: center; padding: 20px 0;'>Seu carrinho está vazio.<br>Que tal adicionar um lanche?</p>";
            } else {
                $total_geral = 0;
                foreach ($_SESSION['carrinho'] as $id => $qtd) {
                    $sql_cart = "SELECT nome, preco FROM produtos WHERE id = $id";
                    $res_cart = $conn->query($sql_cart);
                    if ($row_cart = $res_cart->fetch_assoc()) {
                        $subtotal = $row_cart['preco'] * $qtd;
                        $total_geral += $subtotal;
                        
                        echo "<div class='item-carrinho'>";
                        echo "<span>{$qtd}x " . htmlspecialchars($row_cart['nome']) . "</span>";
                        echo "<span>R$ " . number_format($subtotal, 2, ',', '.') . "</span>";
                        echo "</div>";
                    }
                }
                echo "<div class='total-carrinho'>Total: R$ " . number_format($total_geral, 2, ',', '.') . "</div>";
                echo "<a href='finalizar.php' class='btn-finalizar'>Finalizar Pedido</a>";
                echo "<a href='index.php?acao=limpar' class='btn-limpar'>Esvaziar carrinho</a>";
            }
            ?>
        </div>

    </div>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> <strong>MaxDelivery</strong>. Todos os direitos reservados.</p>
        <div class="footer-links">
            <a href="#">Termos de Uso</a> |
            <a href="#">Política de Privacidade</a> |
            <a href="#">Trabalhe Conosco</a>
        </div>
    </footer>

</body>
</html>