<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>



<?php
//link para o css
echo '<link rel="stylesheet" type="text/css" href="style/style.css">';
require_once 'controllers/UsuarioController.php';
$controller = new UsuarioController();
$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';
if ($acao == 'listar') {
    $controller->listar();
}
if ($acao == 'criar') {
    $controller->criar();
}
if ($acao == 'salvar') {
    $controller->salvar($_POST['nome'], $_POST['email']);
}
if ($acao == 'editar') {
    $controller->editar($_GET['id']);
}
if ($acao == 'atualizar') {
    $controller->atualizar($_POST['id'], $_POST['nome'], $_POST['email']);
}
if ($acao == 'excluir') {
    $controller->excluir($_GET['id']);
}
