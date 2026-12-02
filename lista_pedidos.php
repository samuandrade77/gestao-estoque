<?php
require_once "auth.php";

$sql = "SELECT
            pe.id_pedido,
            pe.id_cliente,
            c.nome AS cliente,
            DATE(pe.data_pedido) AS data_pedido,
            DATE_FORMAT(pe.data_pedido, '%d/%m/%Y') AS data,
            pe.situacao
        FROM pedidos pe
        INNER JOIN clientes c
        ON pe.id_cliente = c.id_cliente
        ORDER BY pe.id_pedido";

$pedidos = $conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$comando = $conexao->prepare(
    "SELECT ip.id_produto, p.nome, ip.quantidade_solicitada, ip.quantidade_separada, ip.preco_unitario
     FROM itens_pedido ip
     INNER JOIN produtos p
     ON ip.id_produto = p.id_produto
     WHERE ip.id_pedido = :id_pedido
     ORDER BY ip.id_item"
);

$resultado = [];

foreach ($pedidos as $pedido) {
    $comando->execute(['id_pedido' => $pedido['id_pedido']]);
    $pedido['itens'] = $comando->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    foreach ($pedido['itens'] as $item) {
        $total += $item['quantidade_solicitada'] * $item['preco_unitario'];
    }
    $pedido['total'] = number_format($total, 2, ",", ".");

    $resultado[] = $pedido;
}

responder(true, "", $resultado);
