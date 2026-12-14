<?php

require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/layout.php';

$tarefas = servico()->listar();

cabecalho('todas_tarefas.php');
?>
<h4>Todas as tarefas</h4>
<hr>
<?php listaDeTarefas($tarefas, 'todas_tarefas.php'); ?>
<?php rodape();
