<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <h2>Produtos</h2>

    <a href="index.php?acao=criarProduto">Novo Produto</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Descrição</th>
            <th>Validade</th>
            <th>Estoque</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($produtos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['nome'] ?></td>
                <td>R$ <?= $p['preco'] ?></td>
                <td><?= $p['descricao'] ?></td>
                <td><?= $p['validade'] ?></td>
                <td><?= $p['estoque'] ?></td>
                <td>
                    <a href="index.php?acao=editarProduto&id=<?= $p['id'] ?>">Editar</a> |
                    <a href="index.php?acao=excluirProduto&id=<?= $p['id'] ?>">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
</body>
</html>