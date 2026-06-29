<?php

declare(strict_types=1);

namespace app\Where;

class Where
{
  private array $conditions = [];
  private array $params     = [];
  private int   $paramCount = 0;

  public function equalTo(string $column, mixed $value): self
  {
    return $this->addComparison($column, '=', $value);
  }

  public function notEqualTo(string $column, mixed $value): self
  {
    return $this->addComparison($column, '!=', $value);
  }

  public function in(string $column, array $values): self
  {
    return $this->addInClause($column, $values, false);
  }

  public function notIn(string $column, array $values): self
  {
    return $this->addInClause($column, $values, true);
  }

  public function isNull(string $column): self
  {
    $this->validateIdentifier($column);
    $this->conditions[] = "{$column} IS NULL";
    return $this;
  }

  public function isNotNull(string $column): self
  {
    $this->validateIdentifier($column);
    $this->conditions[] = "{$column} IS NOT NULL";
    return $this;
  }

  /**
   * Adiciona uma expressão SQL crua (não parametrizada e não validada).
   * Use apenas com conteúdo confiável — NUNCA com entrada do usuário,
   * sob risco de SQL injection.
   */
  public function literal(string $expression): self
  {
    $this->conditions[] = $expression;
    return $this;
  }

  public function getSql(): string
  {
    return implode(' AND ', $this->conditions);
  }

  public function getParams(): array
  {
    return $this->params;
  }

  public function isEmpty(): bool
  {
    return empty($this->conditions);
  }

  private function addComparison(string $column, string $operator, mixed $value): self
  {
    $this->validateIdentifier($column);

    $placeholder = $this->nextPlaceholder($column);

    $this->conditions[]         = "{$column} {$operator} {$placeholder}";
    $this->params[$placeholder] = $value;

    return $this;
  }

  private function addInClause(string $column, array $values, bool $negate): self
  {
    $this->validateIdentifier($column);

    if (empty($values)) {
      throw new \InvalidArgumentException("A lista de valores para IN não pode ser vazia: '{$column}'");
    }

    $placeholders = [];
    foreach ($values as $value) {
      $placeholder                = $this->nextPlaceholder($column);
      $placeholders[]             = $placeholder;
      $this->params[$placeholder] = $value;
    }

    $keyword            = $negate ? 'NOT IN' : 'IN';
    $this->conditions[] = "{$column} {$keyword} (" . implode(', ', $placeholders) . ")";

    return $this;
  }

  /**
   * Valida nomes de colunas/tabelas para prevenir SQL injection em identificadores.
   * PDO não permite bind de identificadores, então validamos via regex.
   */
  private function validateIdentifier(string $identifier): void
  {
    if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_.]*$/', $identifier)) {
      throw new \InvalidArgumentException("Identificador SQL inválido: '{$identifier}'");
    }
  }

  private function nextPlaceholder(string $column): string
  {
    // Remove ponto para montar placeholder válido (ex: t.id -> t_id_0)
    $safe = str_replace('.', '_', $column);
    return ':' . $safe . '_' . $this->paramCount++;
  }
}
