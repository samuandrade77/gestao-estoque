<?php
require_once "auth.php";

$sql = "SELECT p.*, f.nome AS fornecedor
FROM produtos p
INNER JOIN fornecedores f
ON p.id_fornecedor = f.id_fornecedor
ORDER BY p.id_produto";

$comando = $conexao->query($sql);

responder(true, "", $comando->fetchAll(PDO::FETCH_ASSOC));
