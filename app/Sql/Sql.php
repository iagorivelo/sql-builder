<?php

declare(strict_types=1);

namespace app\Sql;

use app\Select\Select;
use PDO;
use PDOException;

class Sql
{
  protected $select;
  protected $query;
  private $isPrepared = false;

  public function select($table = null)
  {
    $this->select = new Select($table);

    return $this->select;
  }

  public function prepareSql(Select $select)
  {
    $this->isPrepared = true;

    $query = "SELECT ";

    $cols = [];

    foreach($select->getColumns() as $key => $value)
    {
      if(gettype($key) == 'string')
      {
        $cols[] = $value . ' AS ' . $key;
      }
      elseif(gettype($key) == 'integer')
      {
        $cols[] = $value;
      }
    }

    if($select->getColumns())
    {
      $query .= implode(', ', $cols);
    }
    else
    {
      $query .= '*';
    }

    $query .= " FROM {$select->getFrom()}";

    if($select->getWhere())
    {
      $query .= " WHERE {$select->getWhere()->getConditions()}";
    }

    $this->query = $query;

    return $this;
  }

  public function buildQuery(Select $select)
  {
    $query = "SELECT ";

    if($select->getColumns())
    {
      $query .= implode(', ', $select->getColumns());
    }
    else
    {
      $query .= '*';
    }

    $query .= " FROM {$select->getFrom()}";

    if($select->getWhere())
    {
      $query .= " WHERE {$select->getWhere()->getConditions()}";
    }

    return $query;
  }

  public function execute()
  {
    if (!$this->isPrepared) {
      throw new \LogicException("You need call prepareSql() before execute().");
    }

    $server   = 'localhost';
    $user     = 'user';
    $password = 'password';
    $database = 'db';

    try
    {
      $conn = new PDO("mysql:host=$server;dbname=$database", $user, $password);
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
      $stmt = $conn->prepare($this->query);
      $stmt->execute();
      
      $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

      return count($result) > 0 ? $result : [];
    }
    catch(PDOException $e)
    {
      echo "Erro de conexão: " . $e->getMessage();
    }
  }
}