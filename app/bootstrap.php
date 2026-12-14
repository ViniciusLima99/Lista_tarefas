<?php

require __DIR__ . '/Conexao.php';
require __DIR__ . '/TarefaService.php';

function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function servico(): TarefaService
{
    static $servico = null;
    return $servico ??= new TarefaService((new Conexao())->conectar());
}

set_exception_handler(function (Throwable $erro) {
    error_log((string) $erro);
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="pt-BR"><meta charset="utf-8"><title>Erro</title>'
        . '<body style="font-family:sans-serif;padding:2rem">'
        . '<h1>Algo deu errado</h1><p>Não foi possível acessar as tarefas agora. Tente novamente em instantes.</p>'
        . '</body></html>';
});
