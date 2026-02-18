<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <h2>Editar Usuário</h2>
    <form method="post" action="index.php?acao=atualizar">
    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
    <h3>Nome: </h3><input name="nome" value="<?= $usuario['nome'] ?>"><br><br>
    <h3>Email: </h3><input name="email" value="<?= $usuario['email'] ?>"><br><br>
    <button>Atualizar</button>
</form>
</body>
</html>

