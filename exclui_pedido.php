<?php
require_once "auth.php";

$id_pedido = $_POST['id_pedido'] ?? "";
$id_pedido = trim($id_pedido);

if (!ctype_digit($id_pedido)) {
    responder(false, "Codigo invalido.");
}

$comando = $conexao->prepare("SELECT COUNT(*) FROM movimentacoes_estoque WHERE id_pedido = :id");
$comando->execute(['id' => $id_pedido]);

if ($comando->fetchColumn() > 0) {
    responder(false, "Esse pedido possui movimentacoes e nao pode ser excluido.");
}

$conexao->beginTransaction();

$comando = $conexao->prepare("DELETE FROM itens_pedido WHERE id_pedido = :id");
$comando->execute(['id' => $id_pedido]);

$comando = $conexao->prepare("DELETE FROM pedidos WHERE id_pedido = :id");
$comando->execute(['id' => $id_pedido]);

if ($comando->rowCount() == 0) {
    responder(false, "Pedido nao encontrado.");
}

$conexao->commit();

responder(true, "Pedido excluido com sucesso!");
