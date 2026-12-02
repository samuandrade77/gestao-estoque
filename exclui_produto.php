<?php
require_once "auth.php";

$id_produto = $_POST['id_produto'] ?? "";
$id_produto = trim($id_produto);

if (!ctype_digit($id_produto)) {
    responder(false, "Codigo invalido.");
}

try {
    $comando = $conexao->prepare("DELETE FROM produtos WHERE id_produto = :id");
    $comando->execute(['id' => $id_produto]);
} catch (PDOException $erro) {
    if ($erro->getCode() == "23000") {
        responder(false, "Esse produto esta em pedidos ou movimentacoes e nao pode ser excluido.");
    }
    throw $erro;
}

if ($comando->rowCount() == 0) {
    responder(false, "Produto nao encontrado.");
}

responder(true, "Produto excluido com sucesso!");
