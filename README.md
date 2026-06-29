# sql-builder

Um construtor de queries SQL leve e fluente em PHP, com foco em **segurança**: os valores são sempre parametrizados via *prepared statements* (PDO) e os identificadores (colunas/tabelas) são validados para prevenir SQL injection.

> Escopo atual: construção de consultas `SELECT` com cláusulas `WHERE` combinadas por `AND`.

## Requisitos

- PHP 8.0+
- Extensão PDO (com driver MySQL, para execução real)
- [Composer](https://getcomposer.org/)

## Instalação

```bash
composer install
```

O autoload PSR-4 já está configurado no [composer.json](composer.json) com o namespace `app\` apontando para `app/`.

## Uso

### Montar a query (sem executar)

Útil para depuração ou para executar manualmente via PDO. `build()` devolve a SQL parametrizada e o mapa de parâmetros:

```php
require_once "vendor/autoload.php";

use app\Sql\Sql;
use app\Where\Where;

$sql   = new Sql();
$where = new Where();

$where->equalTo('id', 1)
      ->isNotNull('nome');

$select = $sql->select(['t' => 'teste_tb'])
              ->columns(['nome'])
              ->where($where);

['sql' => $builtSql, 'params' => $params] = $sql->build($select);

echo $builtSql . PHP_EOL;
// SELECT nome FROM teste_tb AS t WHERE id = :id_0 AND nome IS NOT NULL

print_r($params);
// Array ( [:id_0] => 1 )
```

### Executar contra o banco

`execute()` monta a query, prepara o statement na conexão e devolve as linhas (`fetchAll`):

```php
$result = $sql->execute($select);
// array<int, array<string, mixed>>
```

Requer uma conexão configurada (veja [Conexão com o banco](#conexão-com-o-banco)).

## API

### `Sql`

| Método | Descrição |
| --- | --- |
| `select(string\|array\|null $table = null): Select` | Inicia um `SELECT`. Aceita o nome da tabela ou um alias no formato `['alias' => 'tabela']`. |
| `build(Select $select): array` | Retorna `['sql' => string, 'params' => array]` sem tocar no banco. |
| `execute(Select $select): array` | Executa a query com *prepared statements* e retorna as linhas. |

### `Select`

| Método | Descrição |
| --- | --- |
| `from(string\|array $table): self` | Define a tabela (ou `['alias' => 'tabela']`). |
| `columns(array $columns): self` | Define as colunas. Use `['alias' => 'coluna']` para renomear; índices numéricos viram colunas simples. |
| `where(Where $where): self` | Anexa as condições. |

Sem `columns()`, o `SELECT` usa `*`. Sem tabela definida, `build()` lança `LogicException`.

### `Where`

Todos os métodos de condição retornam `$this` (encadeáveis) e validam o identificador da coluna.

| Método | Resultado |
| --- | --- |
| `equalTo($column, $value)` | `coluna = :ph` |
| `notEqualTo($column, $value)` | `coluna != :ph` |
| `in($column, array $values)` | `coluna IN (:ph, ...)` — lança `InvalidArgumentException` se a lista for vazia |
| `notIn($column, array $values)` | `coluna NOT IN (:ph, ...)` |
| `isNull($column)` | `coluna IS NULL` |
| `isNotNull($column)` | `coluna IS NOT NULL` |
| `literal($expression)` | Expressão SQL crua, **sem validação nem parametrização** |

> ⚠️ `literal()` é um *escape hatch*: use apenas com conteúdo confiável, **nunca** com entrada do usuário, sob risco de SQL injection.

## Conexão com o banco

A classe `app\Database\Connection` é um *singleton* PDO que lê as credenciais de variáveis de ambiente (com *fallbacks* para desenvolvimento):

| Variável | Padrão |
| --- | --- |
| `DB_HOST` | `localhost` |
| `DB_NAME` | `db` |
| `DB_USER` | `user` |
| `DB_PASSWORD` | `password` |
| `DB_CHARSET` | `utf8mb4` |

Em produção, defina-as via ambiente (ou um pacote como [`vlucas/phpdotenv`](https://github.com/vlucas/phpdotenv)). A conexão usa `ERRMODE_EXCEPTION`, `FETCH_ASSOC` e *prepared statements* reais (`ATTR_EMULATE_PREPARES => false`).

## Segurança

- **Valores** nunca são interpolados na SQL — são enviados como parâmetros vinculados (`:placeholder`).
- **Identificadores** (colunas/tabelas) são validados por regex (`^[a-zA-Z_][a-zA-Z0-9_.]*$`), já que o PDO não permite *bind* de identificadores.
- Erros de conexão não expõem detalhes internos.

## Exemplo executável

Veja [index.php](index.php) para um exemplo completo e rode com:

```bash
php index.php
```
