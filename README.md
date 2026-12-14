# Lista de Tarefas em PHP

Aplicação web para cadastrar, editar, concluir e remover tarefas, feita em PHP puro com PDO e MySQL.

![Todas as tarefas](docs/todas.png)

**Stack:** PHP 8.3 · PDO · MySQL 8 · Bootstrap · Apache · Docker Compose · GitHub Actions

## Funcionalidades

- Tarefas pendentes, nova tarefa e lista completa com as concluídas riscadas
- Edição na própria linha, sem sair da página
- Todas as alterações por `POST`, com confirmação antes de remover
- Consultas preparadas (PDO) contra SQL injection e saída escapada contra XSS
- Página de erro amigável quando o banco está fora do ar, sem expor detalhes internos

## Rodando com Docker

```bash
docker compose up --build
```

Acesse http://localhost:8080. O banco e as tabelas são criados na primeira subida a partir de `database/schema.sql`.

## Rodando sem Docker

1. Crie o banco `lista_tarefas` e rode `database/schema.sql`.
2. Aponte o Apache (ou `php -S localhost:8080 -t public`) para a pasta `public`.
3. Configure a conexão com variáveis de ambiente: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.

## Estrutura

```
app/
  Conexao.php        conexão PDO a partir de variáveis de ambiente
  TarefaService.php  inserir, listar, atualizar, concluir e remover
  bootstrap.php      carregamento, escape de HTML e tratamento de erros
public/              páginas, ações e estilos (raiz do servidor web)
database/schema.sql  tabelas e status iniciais
```

Só a pasta `public` fica exposta ao servidor web; as classes ficam fora dela.
