<?php

function cabecalho(string $ativo): void
{
    $itens = [
        'index.php' => 'Tarefas pendentes',
        'nova_tarefa.php' => 'Nova tarefa',
        'todas_tarefas.php' => 'Todas as tarefas',
    ];
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de Tarefas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <nav class="navbar navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="img/logo.png" width="30" height="30" class="d-inline-block align-top" alt="">
                Lista de Tarefas
            </a>
        </div>
    </nav>

    <div class="container app">
        <div class="row">
            <div class="col-sm-3 menu">
                <ul class="list-group">
                    <?php foreach ($itens as $pagina => $titulo) { ?>
                        <li class="list-group-item <?= $pagina === $ativo ? 'active' : '' ?>">
                            <a href="<?= $pagina ?>"><?= $titulo ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-sm-9">
                <div class="container pagina">
    <?php
}

function rodape(): void
{
    ?>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('[data-editar]').forEach(function (botao) {
            botao.addEventListener('click', function () {
                var linha = document.getElementById('tarefa_' + botao.dataset.editar);
                linha.querySelector('.texto').hidden = true;
                linha.querySelector('.form-editar').hidden = false;
                linha.querySelector('.form-editar input[name=tarefa]').focus();
            });
        });
    </script>
</body>
</html>
    <?php
}

function listaDeTarefas(array $tarefas, string $voltar): void
{
    if (!$tarefas) {
        echo '<p class="text-muted">Nenhuma tarefa por aqui.</p>';
        return;
    }
    foreach ($tarefas as $tarefa) {
        $pendente = (int) $tarefa->id_status === TarefaService::PENDENTE;
        ?>
        <div class="row mb-3 d-flex align-items-center tarefa" id="tarefa_<?= (int) $tarefa->id ?>">
            <div class="col-sm-9">
                <span class="texto <?= $pendente ? '' : 'concluida' ?>">
                    <?= e($tarefa->tarefa) ?>
                    <small class="text-muted">(<?= e($tarefa->status) ?>)</small>
                </span>
                <form class="form-editar form-inline" method="post" action="acoes.php" hidden>
                    <input type="hidden" name="acao" value="atualizar">
                    <input type="hidden" name="id" value="<?= (int) $tarefa->id ?>">
                    <input type="hidden" name="voltar" value="<?= e($voltar) ?>">
                    <input type="text" name="tarefa" class="form-control mr-2 flex-grow-1" value="<?= e($tarefa->tarefa) ?>" maxlength="500" required>
                    <button type="submit" class="btn btn-info btn-sm">Salvar</button>
                </form>
            </div>
            <div class="col-sm-3 mt-2 d-flex justify-content-end acoes">
                <?php if ($pendente) { ?>
                    <form method="post" action="acoes.php">
                        <input type="hidden" name="acao" value="concluir">
                        <input type="hidden" name="id" value="<?= (int) $tarefa->id ?>">
                        <input type="hidden" name="voltar" value="<?= e($voltar) ?>">
                        <button type="submit" class="btn btn-link text-success" title="Concluir"><i class="fas fa-check-square fa-lg"></i></button>
                    </form>
                    <button type="button" class="btn btn-link text-info" title="Editar" data-editar="<?= (int) $tarefa->id ?>"><i class="fas fa-edit fa-lg"></i></button>
                <?php } ?>
                <form method="post" action="acoes.php" onsubmit="return confirm('Remover esta tarefa?')">
                    <input type="hidden" name="acao" value="remover">
                    <input type="hidden" name="id" value="<?= (int) $tarefa->id ?>">
                    <input type="hidden" name="voltar" value="<?= e($voltar) ?>">
                    <button type="submit" class="btn btn-link text-danger" title="Remover"><i class="fas fa-trash-alt fa-lg"></i></button>
                </form>
            </div>
        </div>
        <?php
    }
}
