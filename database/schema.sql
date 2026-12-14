CREATE TABLE IF NOT EXISTS tb_status (
    id INT PRIMARY KEY,
    status VARCHAR(25) NOT NULL
);

INSERT IGNORE INTO tb_status (id, status) VALUES (1, 'pendente'), (2, 'concluido');

CREATE TABLE IF NOT EXISTS tb_tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_status INT NOT NULL DEFAULT 1,
    tarefa TEXT NOT NULL,
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_status) REFERENCES tb_status (id)
) DEFAULT CHARSET = utf8mb4;
