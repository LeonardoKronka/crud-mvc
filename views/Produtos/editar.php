<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <h2>Editar Produto</h2>
    <form method="post" action="index.php?acao=atualizarProduto">
        <input type="hidden" name="id" value="<?= $produto['id'] ?>">

        <h3>Nome:</h3>
        <input name="nome" value="<?= $produto['nome'] ?>"><br><br>

        <h3>Preço:</h3>
        <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>"><br><br>

        <h3>Descrição:</h3>
        <textarea name="descricao"><?= $produto['descricao'] ?></textarea><br><br>

        <h3>Validade:</h3>
        <input type="date" name="validade" value="<?= $produto['validade'] ?>"><br><br>

        <h3>Estoque:</h3>
        <input type="number" name="estoque" value="<?= $produto['estoque'] ?>"><br><br>

        <button>Atualizar</button>
    </form>
</body>
</html>