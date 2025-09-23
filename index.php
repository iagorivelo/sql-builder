<?php

require_once "vendor/autoload.php";

use app\Sql\Sql;
use app\Where\Where;

$sql   = new Sql();
$where = new Where();

$where->equalTo('id', 1);
$where->isNotNull('nome');

$select = $sql->select(['t' => 'teste_tb'])->columns([
  'nome'
])->where($where);

// $rs = $sql->prepareSql($select)->execute();
$sql->buildQuery($select);

/* Retorno tem que ser parecido com essa consulta -> SELECT nome FROM teste_tb AS t WHERE id = '1' AND nome IS NOT NULL */