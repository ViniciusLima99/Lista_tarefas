<?php

require __DIR__ . '/../app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido');
}

$acao = $_POST['acao'] ?? '';
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$tarefa = trim($_POST['tarefa'] ?? '');
$voltar = in_array($_POST['voltar'] ?? '', ['index.php', 'todas_tarefas.php'], true) ? $_POST['voltar'] : 'index.php';

switch ($acao) {
    case 'inserir':
        if ($tarefa === '') {
            header('Location: nova_tarefa.php?erro=1');
            exit;
        }
        servico()->inserir(mb_substr($tarefa, 0, 500));
        header('Location: nova_tarefa.php?inclusao=1');
        exit;

    case 'atualizar':
        if ($id && $tarefa !== '') {
            servico()->atualizar($id, mb_substr($tarefa, 0, 500));
        }
        break;

    case 'concluir':
        if ($id) {
            servico()->concluir($id);
        }
        break;

    case 'remover':
        if ($id) {
            servico()->remover($id);
        }
        break;

    default:
        http_response_code(400);
        exit('Ação inválida');
}

header("Location: $voltar");
