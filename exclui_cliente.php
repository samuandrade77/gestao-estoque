<?php
require_once "auth.php";

$id_cliente = $_POST['id_cliente'] ?? "";
$id_cliente = trim($id_cliente);

if (!ctype_digit($id_cliente)) {
    responder(false, "Codigo invalido.");
}

try {
    $comando = $conexao->prepare("DELETE FROM clientes WHERE id_cliente = :id");
    $comando->execute(['id' => $id_cliente]);
} catch (PDOException $erro) {
    if ($erro->getCode() == "23000") {
        responder(false, "Esse cliente possui pedidos e nao pode ser excluido.");
    }
    throw $erro;
}

if ($comando->rowCount() == 0) {
    responder(false, "Cliente nao encontrado.");
}

responder(true, "Cliente excluido com sucesso!");
