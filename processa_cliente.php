<?php
require_once "auth.php";

$id_cliente = $_POST['id_cliente'] ?? "";
$id_cliente = trim($id_cliente);

$nome_cliente = $_POST['nome_cliente'] ?? "";
$nome_cliente = trim($nome_cliente);

$telefone_cliente = $_POST['telefone_cliente'] ?? "";
$telefone_cliente = trim($telefone_cliente);

$email_cliente = $_POST['email_cliente'] ?? "";
$email_cliente = trim($email_cliente);

$confirmar_email = $_POST['confirmar_email'] ?? "";
$confirmar_email = trim($confirmar_email);

$endereco_cliente = $_POST['endereco_cliente'] ?? "";
$endereco_cliente = trim($endereco_cliente);

if ($nome_cliente == "" ||
    $telefone_cliente == "" ||
    $email_cliente == "" ||
    $confirmar_email == "" ||
    $endereco_cliente == ""
    )
{
    responder(false, "Dados invalidos");
} elseif (!ctype_digit($telefone_cliente) || strlen($telefone_cliente) < 10 || strlen($telefone_cliente) > 11) {
    responder(false, "O telefone deve ter 10 ou 11 numeros, com DDD.");
} elseif (!filter_var($email_cliente, FILTER_VALIDATE_EMAIL)) {
    responder(false, "Email invalido.");
} elseif ($email_cliente != $confirmar_email) {
    responder(false, "Os emails nao conferem.");
} else {

if ($id_cliente != "") {
    $comando = $conexao->prepare("SELECT id_cliente FROM clientes WHERE id_cliente = :id");
    $comando->execute(['id' => $id_cliente]);

    if (!$comando->fetch()) {
        responder(false, "Cliente nao encontrado.");
    }

    $sql = "UPDATE clientes SET nome = :nome, telefone = :telefone, email = :email, endereco = :endereco
    WHERE id_cliente = :id_cliente";

    $comando = $conexao->prepare($sql);

    $comando->bindParam(':nome', $nome_cliente);
    $comando->bindParam(':telefone', $telefone_cliente);
    $comando->bindParam(':email', $email_cliente);
    $comando->bindParam(':endereco', $endereco_cliente);
    $comando->bindParam(':id_cliente', $id_cliente);

    $comando->execute();
    responder(true, "Cliente alterado com sucesso!");
}

$sql = "INSERT INTO clientes
(nome, telefone, email, endereco)
VALUES
(:nome, :telefone, :email, :endereco)";

$comando = $conexao->prepare($sql);

$comando->bindParam(':nome', $nome_cliente);
$comando->bindParam(':telefone', $telefone_cliente);
$comando->bindParam(':email', $email_cliente);
$comando->bindParam(':endereco', $endereco_cliente);

$comando->execute();
responder(true, "Cliente cadastrado com sucesso! Codigo: " . $conexao->lastInsertId());
}
