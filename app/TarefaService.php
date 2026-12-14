<?php

class TarefaService
{
    const PENDENTE = 1;
    const CONCLUIDA = 2;

    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    public function inserir(string $tarefa): void
    {
        $stmt = $this->conexao->prepare('INSERT INTO tb_tarefas (tarefa) VALUES (:tarefa)');
        $stmt->execute([':tarefa' => $tarefa]);
    }

    public function listar(?int $status = null): array
    {
        $sql = 'SELECT t.id, t.id_status, s.status, t.tarefa, t.data_cadastro
                FROM tb_tarefas t
                LEFT JOIN tb_status s ON t.id_status = s.id';
        $params = [];
        if ($status !== null) {
            $sql .= ' WHERE t.id_status = :status';
            $params[':status'] = $status;
        }
        $sql .= ' ORDER BY t.id_status, t.data_cadastro DESC';

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function atualizar(int $id, string $tarefa): bool
    {
        $stmt = $this->conexao->prepare('UPDATE tb_tarefas SET tarefa = :tarefa WHERE id = :id');
        return $stmt->execute([':tarefa' => $tarefa, ':id' => $id]);
    }

    public function concluir(int $id): void
    {
        $stmt = $this->conexao->prepare('UPDATE tb_tarefas SET id_status = :status WHERE id = :id');
        $stmt->execute([':status' => self::CONCLUIDA, ':id' => $id]);
    }

    public function remover(int $id): void
    {
        $stmt = $this->conexao->prepare('DELETE FROM tb_tarefas WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}
