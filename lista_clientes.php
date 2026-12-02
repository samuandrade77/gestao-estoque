<?php
require_once "auth.php";

$sql = "SELECT * FROM clientes ORDER BY id_cliente";

$comando = $conexao->query($sql);

responder(true, "", $comando->fetchAll(PDO::FETCH_ASSOC));
