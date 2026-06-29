<?php

declare(strict_types=1);

namespace app\Database;

use PDO;
use PDOException;

/**
 * Singleton de conexão com o banco de dados.
 * Lê as credenciais de variáveis de ambiente (recomendado)
 * ou usa os valores padrão como fallback.
 *
 * Exemplo de uso com $_ENV ou .env (via vlucas/phpdotenv):
 *   DB_HOST, DB_NAME, DB_USER, DB_PASSWORD, DB_CHARSET
 */
class Connection
{
  private static ?PDO $instance = null;

  // Impede instanciação e clonagem externas
  private function __construct() {}
  private function __clone() {}

  public static function getInstance(): PDO
  {
    if (self::$instance !== null) {
      return self::$instance;
    }

    $host    = $_ENV['DB_HOST']     ?? 'localhost';
    $dbname  = $_ENV['DB_NAME']     ?? 'db';
    $user    = $_ENV['DB_USER']     ?? 'user';
    $pass    = $_ENV['DB_PASSWORD'] ?? 'password';
    $charset = $_ENV['DB_CHARSET']  ?? 'utf8mb4';

    try {
      self::$instance = new PDO(
        "mysql:host={$host};dbname={$dbname};charset={$charset}",
        $user,
        $pass,
        [
          PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
          PDO::ATTR_EMULATE_PREPARES   => false, // Prepared statements reais
        ]
      );
    } catch (PDOException) {
      // Não expõe detalhes de conexão em produção
      throw new \RuntimeException("Falha na conexão com o banco de dados.");
    }

    return self::$instance;
  }
}
