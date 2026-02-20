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
require_once 'controllers/ProdutosController.php';

$produtoController = new ProdutoController();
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


$acao2 = isset($_GET['acao']) ? $_GET['acao'] : 'listarProduto';
if ($acao2 == 'listarProduto') {
    $produtoController->listarProduto();
}
if ($acao2 == 'criarProduto') {
    $produtoController->criarProduto();
}
if ($acao2 == 'salvarProduto') {
    $produtoController->salvarProduto(
    $_POST['nome'],
    $_POST['preco'],
    $_POST['descricao'],
    $_POST['validade'],
    $_POST['estoque']
);
}
if ($acao2 == 'editarProduto') {
    $produtoController->editarProduto($_GET['id']);
}
if ($acao2 == 'atualizarProduto') {
    $produtoController->atualizarProduto(
    $_POST['id'],
    $_POST['nome'],
    $_POST['preco'],
    $_POST['descricao'],
    $_POST['validade'],
    $_POST['estoque']
);
}
if ($acao2 == 'excluirProduto') {
    $produtoController->excluirProduto($_GET['id']);
}