<?php
require_once "auth.php";

$sql = "SELECT * FROM fornecedores ORDER BY id_fornecedor";

$comando = $conexao->query($sql);

responder(true, "", $comando->fetchAll(PDO::FETCH_ASSOC));
