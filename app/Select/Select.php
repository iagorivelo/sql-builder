<?php

declare(strict_types=1);

namespace app\Select;

use app\Where\Where;

class Select
{
  private string|array|null $from    = null;
  private array             $columns = [];
  private ?Where            $where   = null;

  public function __construct(string|array|null $table = null)
  {
    if ($table !== null) {
      $this->from = $table;
    }
  }

  public function from(string|array $table): self
  {
    $this->from = $table;
    return $this;
  }

  public function columns(array $columns): self
  {
    $this->columns = $columns;
    return $this;
  }

  public function where(Where $where): self
  {
    $this->where = $where;
    return $this;
  }

  public function getFrom(): string
  {
    if ($this->from === null) {
      throw new \LogicException("Nenhuma tabela definida para o SELECT.");
    }

    if (is_array($this->from)) {
      // Formato: ['alias' => 'nome_tabela']
      $alias     = (string) array_key_first($this->from);
      $tableName = $this->from[$alias];
      return "{$tableName} AS {$alias}";
    }

    return $this->from;
  }

  public function getColumns(): array
  {
    return $this->columns;
  }

  public function getWhere(): ?Where
  {
    return $this->where;
  }
}