<?php
require_once "auth.php";

$id_pedido = $_POST['id_pedido'] ?? "";
$id_pedido = trim($id_pedido);

$id_cliente = $_POST['id_cliente'] ?? "";
$id_cliente = trim($id_cliente);

$data_pedido = $_POST['data_pedido'] ?? "";
$data_pedido = trim($data_pedido);

$produtos = $_POST['id_produto'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];
$precos = $_POST['preco_unitario'] ?? [];

if (!ctype_digit($id_cliente) || !data_valida($data_pedido) || !is_array($produtos) || count($produtos) == 0) {
    responder(false, "Informe o cliente, a data e pelo menos um produto.");
}
if ($data_pedido > date('Y-m-d')) {
    responder(false, "A data do pedido nao pode ser futura.");
}

$comando = $conexao->prepare("SELECT id_cliente FROM clientes WHERE id_cliente = :id");
$comando->execute(['id' => $id_cliente]);

if (!$comando->fetch()) {
    responder(false, "Cliente nao encontrado.");
}

$itens = [];
$comando = $conexao->prepare("SELECT id_produto FROM produtos WHERE id_produto = :id");

foreach ($produtos as $posicao => $id_produto) {
    $id_produto = trim($id_produto);
    $quantidade = trim($quantidades[$posicao] ?? "");
    $preco = trim($precos[$posicao] ?? "");

    if (!ctype_digit($id_produto) || !ctype_digit($quantidade) || $quantidade <= 0 || !is_numeric($preco) || $preco <= 0) {
        responder(false, "Preencha o codigo, a quantidade e o preco de todos os produtos.");
    }
    if (isset($itens[(int) $id_produto])) {
        responder(false, "O produto " . $id_produto . " foi informado mais de uma vez.");
    }

    $comando->execute(['id' => $id_produto]);

    if (!$comando->fetch()) {
        responder(false, "Produto " . $id_produto . " nao encontrado.");
    }

    $itens[(int) $id_produto] = ['quantidade' => (int) $quantidade, 'preco' => $preco];
}

$conexao->beginTransaction();

$data_hora = $data_pedido . " " . date('H:i:s');
$situacao_atual = "Pendente";

if ($id_pedido == "") {
    $comando = $conexao->prepare(
        "INSERT INTO pedidos (id_cliente, id_usuario, data_pedido, situacao)
         VALUES (:id_cliente, :id_usuario, :data_pedido, 'Pendente')"
    );
    $comando->execute([
        'id_cliente' => $id_cliente,
        'id_usuario' => $usuario_logado['id_usuario'],
        'data_pedido' => $data_hora
    ]);
    $id_pedido = $conexao->lastInsertId();
    $mensagem = "Pedido cadastrado com sucesso! Codigo: " . $id_pedido;
} else {
    $comando = $conexao->prepare("SELECT situacao FROM pedidos WHERE id_pedido = :id FOR UPDATE");
    $comando->execute(['id' => $id_pedido]);
    $situacao_atual = $comando->fetchColumn();

    if ($situacao_atual === false) {
        responder(false, "Pedido nao encontrado.");
    }

    $comando = $conexao->prepare(
        "UPDATE pedidos SET id_cliente = :id_cliente, data_pedido = :data_pedido WHERE id_pedido = :id"
    );
    $comando->execute(['id_cliente' => $id_cliente, 'data_pedido' => $data_hora, 'id' => $id_pedido]);
    $mensagem = "Pedido alterado com sucesso!";
}

$comando = $conexao->prepare("SELECT * FROM itens_pedido WHERE id_pedido = :id FOR UPDATE");
$comando->execute(['id' => $id_pedido]);

foreach ($comando->fetchAll(PDO::FETCH_ASSOC) as $antigo) {
    $codigo = (int) $antigo['id_produto'];

    if (!isset($itens[$codigo])) {
        if ($antigo['quantidade_separada'] > 0) {
            responder(false, "O produto " . $codigo . " ja foi separado e nao pode ser removido.");
        }
        $remove = $conexao->prepare("DELETE FROM itens_pedido WHERE id_item = :id");
        $remove->execute(['id' => $antigo['id_item']]);
        continue;
    }

    if ($itens[$codigo]['quantidade'] < $antigo['quantidade_separada']) {
        responder(false, "A quantidade do produto " . $codigo . " nao pode ser menor que a ja separada.");
    }

    $altera = $conexao->prepare(
        "UPDATE itens_pedido SET quantidade_solicitada = :quantidade, preco_unitario = :preco WHERE id_item = :id"
    );
    $altera->execute([
        'quantidade' => $itens[$codigo]['quantidade'],
        'preco' => $itens[$codigo]['preco'],
        'id' => $antigo['id_item']
    ]);
    unset($itens[$codigo]);
}

$comando = $conexao->prepare(
    "INSERT INTO itens_pedido
     (id_pedido, id_produto, quantidade_solicitada, quantidade_separada, preco_unitario)
     VALUES
     (:id_pedido, :id_produto, :quantidade, 0, :preco)"
);

foreach ($itens as $codigo => $item) {
    $comando->execute([
        'id_pedido' => $id_pedido,
        'id_produto' => $codigo,
        'quantidade' => $item['quantidade'],
        'preco' => $item['preco']
    ]);
}

if ($situacao_atual != "Cancelado") {
    $comando = $conexao->prepare(
        "SELECT SUM(quantidade_separada) AS separada, SUM(quantidade_solicitada) AS solicitada
         FROM itens_pedido WHERE id_pedido = :id"
    );
    $comando->execute(['id' => $id_pedido]);
    $soma = $comando->fetch(PDO::FETCH_ASSOC);

    if ($soma['separada'] == 0) {
        $situacao = "Pendente";
    } elseif ($soma['separada'] == $soma['solicitada']) {
        $situacao = "Concluído";
    } else {
        $situacao = "Em separação";
    }

    $comando = $conexao->prepare("UPDATE pedidos SET situacao = :situacao WHERE id_pedido = :id");
    $comando->execute(['situacao' => $situacao, 'id' => $id_pedido]);
}

$conexao->commit();

responder(true, $mensagem);
