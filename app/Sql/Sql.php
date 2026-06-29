<?php

declare(strict_types=1);

namespace app\Sql;

use app\Select\Select;
use app\Database\Connection;

class Sql
{
  public function select(string|array|null $table = null): Select
  {
    return new Select($table);
  }

  /**
   * Monta a SQL parametrizada e retorna a query junto com os parâmetros.
   * Pode ser usado para depuração ou para executar via PDO manualmente.
   *
   * @return array{sql: string, params: array<string, mixed>}
   */
  public function build(Select $select): array
  {
    $columnsSql = !empty($select->getColumns())
      ? $this->buildColumns($select->getColumns())
      : '*';

    $sql    = "SELECT {$columnsSql} FROM {$select->getFrom()}";
    $params = [];
    $where  = $select->getWhere();

    if ($where !== null && !$where->isEmpty()) {
      $sql   .= " WHERE {$where->getSql()}";
      $params = $where->getParams();
    }

    return ['sql' => $sql, 'params' => $params];
  }

  /**
   * Executa a query de forma segura com prepared statements.
   *
   * @return array<int, array<string, mixed>>
   */
  public function execute(Select $select): array
  {
    ['sql' => $sql, 'params' => $params] = $this->build($select);

    $stmt = Connection::getInstance()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
  }

  /**
   * Monta a lista de colunas, suportando aliases: ['alias' => 'coluna'].
   */
  private function buildColumns(array $columns): string
  {
    $parts = [];

    foreach ($columns as $alias => $column) {
      $parts[] = is_string($alias)
        ? "{$column} AS {$alias}"
        : $column;
    }

    return implode(', ', $parts);
  }
}
