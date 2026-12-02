<?php
require_once "auth.php";

$id_fornecedor = $_POST['id_fornecedor'] ?? "";
$id_fornecedor = trim($id_fornecedor);

if (!ctype_digit($id_fornecedor)) {
    responder(false, "Codigo invalido.");
}

try {
    $comando = $conexao->prepare("DELETE FROM fornecedores WHERE id_fornecedor = :id");
    $comando->execute(['id' => $id_fornecedor]);
} catch (PDOException $erro) {
    if ($erro->getCode() == "23000") {
        responder(false, "Esse fornecedor possui produtos e nao pode ser excluido.");
    }
    throw $erro;
}

if ($comando->rowCount() == 0) {
    responder(false, "Fornecedor nao encontrado.");
}

responder(true, "Fornecedor excluido com sucesso!");
