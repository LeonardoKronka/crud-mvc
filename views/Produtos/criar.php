<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Produto</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <h2>Novo Produto</h2>
    <form method="post" action="index.php?acao=salvarProduto">
        <h3>Nome:</h3>
        <input name="nome" required><br><br>

        <h3>Preço:</h3>
        <input type="number" step="0.01" name="preco" required><br><br>

        <h3>Descrição:</h3>
        <textarea name="descricao" required></textarea><br><br>

        <h3>Validade:</h3>
        <input type="date" name="validade" required><br><br>

        <h3>Estoque:</h3>
        <input type="number" name="estoque" required><br><br>

        <button>Salvar</button>
    </form>
</body>
</html>