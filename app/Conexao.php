<?php

class Conexao
{
    public function conectar(): PDO
    {
        $host = getenv('DB_HOST') ?: 'localhost';
        $porta = getenv('DB_PORT') ?: '3306';
        $banco = getenv('DB_NAME') ?: 'lista_tarefas';

        return new PDO(
            "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
            getenv('DB_USER') ?: 'root',
            getenv('DB_PASSWORD') ?: '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            ]
        );
    }
}
