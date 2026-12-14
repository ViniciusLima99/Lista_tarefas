<?php

require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/layout.php';

$tarefas = servico()->listar(TarefaService::PENDENTE);

cabecalho('index.php');
?>
<h4>Tarefas pendentes</h4>
<hr>
<?php listaDeTarefas($tarefas, 'index.php'); ?>
<?php rodape();
