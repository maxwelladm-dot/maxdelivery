<?php
include 'includes/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $imagem_caminho = ""; // Caminho padrão vazio caso não envie foto

    // LÓGICA DE UPLOAD DE IMAGEM (O "Músculo" do Back-End)
    // Verifica se um arquivo foi enviado e se não houve erros
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $diretorio = "assets/img/";
        
        // Cria a pasta automaticamente se ela não existir
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        // Pega a extensão original do arquivo (.jpg, .png)
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        
        // Cria um nome único com md5 e a hora atual para evitar fotos com nomes iguais
        $nome_imagem = md5(time()) . "." . $extensao;
        $caminho_completo = $diretorio . $nome_imagem;

        // Move o arquivo da memória temporária para a pasta do nosso projeto
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho_completo)) {
            $imagem_caminho = $caminho_completo; // Salva o caminho para pôr no banco de dados
        }
    }

    // O comando SQL agora inclui a coluna 'imagem'
    $sql = "INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    // 'ssds': String, String, Double, String
    $stmt->bind_param("ssds", $nome, $descricao, $preco, $imagem_caminho);

    if ($stmt->execute()) {
        $mensagem = "<p style='color: #155724; background-color: #d4edda; padding: 10px; border-radius: 4px;'>Produto cadastrado com foto! 🍔📸</p>";
    } else {
        $mensagem = "<p style='color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 4px;'>Erro ao cadastrar: " . $conn->error . "</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>MaxDelivery - Painel Admin</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; text-align: center; padding: 40px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); display: inline-block; text-align: left; width: 100%; max-width: 400px; }
        h2 { color: #333; margin-bottom: 20px; text-align: center; }
        label { font-weight: bold; color: #555; display: block; margin-top: 15px; }
        input[type="text"], input[type="number"], textarea, input[type="file"] { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; padding: 12px; margin-top: 20px; background-color: #ff6b6b; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background-color: #ff5252; }
        .btn-menu { display: block; text-align: center; margin-top: 20px; color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Adicionar ao Cardápio 🍕</h2>

        <?php if(isset($mensagem)) echo $mensagem; ?>

        <form action="cadastro_produto.php" method="POST" enctype="multipart/form-data">
            <label for="nome">Nome do Lanche:</label>
            <input type="text" id="nome" name="nome" required placeholder="Ex: X-Tudo Especial">

            <label for="descricao">Ingredientes:</label>
            <textarea id="descricao" name="descricao" rows="4" required placeholder="Ex: Pão artesanal, blend 200g, queijo prato..."></textarea>

            <label for="preco">Preço (R$):</label>
            <input type="number" id="preco" name="preco" step="0.01" required placeholder="Ex: 35.90">

            <label for="imagem">Foto do Lanche (.jpg, .png):</label>
            <input type="file" id="imagem" name="imagem" accept="image/png, image/jpeg">

            <button type="submit">Salvar Produto com Foto</button>
        </form>
        
        <a href="index.php" class="btn-menu">🏠 Ver Cardápio (Cliente)</a>
        <a href="admin_pedidos.php" class="btn-menu">👨‍🍳 Ver Pedidos</a>
    </div>

</body>
</html>