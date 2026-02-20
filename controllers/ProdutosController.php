<?php
require_once __DIR__ . '/../models/Produtos.php';

class ProdutoController
{
    private $model;

    public function __construct()
    {
        $this->model = new Produto();
    }

    public function listarProduto()
    {
        $produtos = $this->model->listarProduto();
        include 'views/Produtos/listar.php';
    }

    public function criarProduto()
    {
        include 'views/Produtos/criar.php';
    }

    public function salvarProduto($nome, $preco, $descricao, $validade, $estoque)
{
    $this->model->criar($nome, $preco, $descricao, $validade, $estoque);
    header("Location: index.php");
}

    public function editarProduto($id)
    {
        $produto = $this->model->buscar($id);
        include 'views/Produtos/editar.php';
    }

    public function atualizarProduto($id, $nome, $preco, $descricao, $validade, $estoque)
{
    $this->model->atualizar($id, $nome, $preco, $descricao, $validade, $estoque);
    header("Location: index.php");
}

    public function excluirProduto($id)
    {
        $this->model->excluir($id);
        header("Location: index.php");
    }
}