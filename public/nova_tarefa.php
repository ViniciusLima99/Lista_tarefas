<?php

require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/layout.php';

cabecalho('nova_tarefa.php');
?>
<h4>Nova tarefa</h4>
<hr>
<?php if (isset($_GET['inclusao'])) { ?>
    <div class="alert alert-success">Tarefa adicionada.</div>
<?php } elseif (isset($_GET['erro'])) { ?>
    <div class="alert alert-danger">Escreva a descrição da tarefa.</div>
<?php } ?>
<form method="post" action="acoes.php">
    <input type="hidden" name="acao" value="inserir">
    <div class="form-group">
        <label for="tarefa">Descrição da tarefa</label>
        <input type="text" class="form-control" id="tarefa" name="tarefa" maxlength="500" placeholder="Ex.: lavar o carro" required autofocus>
    </div>
    <button type="submit" class="btn btn-success">Cadastrar</button>
</form>
<?php rodape();
