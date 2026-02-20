<?php
require_once __DIR__ . '/../app/config/conexao.php';

class Produto
{
    public function listarProduto()
    {
        global $pdo;
        return $pdo->query("SELECT * FROM produtos")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function criar($nome, $preco, $descricao, $validade, $estoque)
{
    global $pdo;
    $stmt = $pdo->prepare(
        "INSERT INTO produtos (nome, preco, descricao, validade, estoque) 
         VALUES (?, ?, ?, ?, ?)"
    );
    return $stmt->execute([$nome, $preco, $descricao, $validade, $estoque]);
}

    public function buscar($id)
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $nome, $preco, $descricao, $validade, $estoque)
{
    global $pdo;
    $stmt = $pdo->prepare(
        "UPDATE produtos 
         SET nome=?, preco=?, descricao=?, validade=?, estoque=? 
         WHERE id=?"
    );
    return $stmt->execute([$nome, $preco, $descricao, $validade, $estoque, $id]);
}

    public function excluir($id)
    {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id=?");
        return $stmt->execute([$id]);
    }
}