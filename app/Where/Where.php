<?php

declare(strict_types=1);

namespace app\Where;

class Where
{
  protected $conditions = [];

  public function equalTo(string $column, string $value)
  {
    $this->conditions[] = "$column = '$value'";
  }

  public function notEqualTo(string $column, string $value)
  {
    $this->conditions[] = "$column != '$value'";
  }

  public function in(string $column, array $values)
  {
    $valuesStr = implode("', '", $values);

    $this->conditions[] = "$column IN ('$valuesStr')";
  }

  public function notIn(string $column, array $values)
  {
    $valuesStr = implode("', '", $values);

    $this->conditions[] = "$column NOT IN ('$valuesStr')";
  }

  public function literal(string $query)
  {
    $this->conditions[] = $query;
  }

  public function isNull(string $column)
  {
    $this->conditions[] = "$column IS NULL";
  }

  public function isNotNull(string $column)
  {
    $this->conditions[] = "$column IS NOT NULL";
  }

  public function getConditions()
  {
    return implode(' AND ', $this->conditions);
  }
}