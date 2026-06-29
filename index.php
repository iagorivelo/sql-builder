<?php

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

// Inspecionar a query montada (útil para debug)
['sql' => $builtSql, 'params' => $params] = $sql->build($select);

echo $builtSql . PHP_EOL;
// SELECT nome FROM teste_tb AS t WHERE id = :id_0 AND nome IS NOT NULL

print_r($params);
// Array ( [:id_0] => 1 )

// Executar contra o banco (requer conexão configurada via $_ENV ou .env)
// $result = $sql->execute($select);
// var_dump($result);
