<?php
date_default_timezone_set('America/Sao_Paulo');

function responder($sucesso, $mensagem, $dados = [], $codigo = 200)
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(
        ['sucesso' => $sucesso, 'mensagem' => $mensagem, 'dados' => $dados],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

set_exception_handler(function ($erro) {
    error_log($erro->getMessage());
    responder(false, "Erro interno no servidor.", [], 500);
});

function data_valida($data)
{
    $objeto = DateTime::createFromFormat('Y-m-d', $data);
    return $objeto && $objeto->format('Y-m-d') === $data;
}
