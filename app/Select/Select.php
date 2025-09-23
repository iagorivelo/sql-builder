<?php

namespace app\Select;

use app\Where\Where;

class Select
{
  protected $from;
  protected $columns = [];
  protected $where;

  public function __construct($table = null)
  {
    if(isset($table) && !empty($table))
    {
      $this->from = $table;
    }
  }

  public function from($table): Select
  {
    $this->from = $table;

    return $this;
  }

  public function columns(array $columns): Select
  {
    $this->columns = $columns;

    return $this;
  }

  public function where(Where $where): Select
  {
    $this->where = $where;

    return $this;
  }

  public function getFrom(): string
  {
    return is_array($this->from) ? array_values($this->from)[0] . ' AS ' . array_keys($this->from)[0] : $this->from;
  }

  public function getColumns(): array
  {
    return $this->columns;
  }

  public function getWhere(): Where
  {
    return $this->where;
  }
}