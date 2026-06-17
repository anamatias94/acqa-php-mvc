<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Database
 *
 * DESIGN PATTERN: SINGLETON
 * --------------------------------------------------
 * Garante que exista UMA única conexão com o banco em toda a aplicação.
 * O construtor é privado, então ninguém consegue dar "new Database()" por fora.
 * A única forma de obter a conexão é chamando Database::getInstance().
 */
class Database
{
    /** A única instância da classe (coração do Singleton) */
    private static ?Database $instance = null;

    /** A conexão PDO de verdade */
    private PDO $connection;

    /** Construtor PRIVADO: impede criar a classe de fora com "new" */
    private function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/config.php';
        $db = $config['db'];

        $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset={$db['charset']}";

        try {
            $this->connection = new PDO($dsn, $db['user'], $db['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('Erro de conexão com o banco de dados: ' . $e->getMessage());
        }
    }

    /** Ponto de acesso global ao Singleton */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Retorna o objeto PDO para os Models executarem queries */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /** Impede clonar a instância (reforça o Singleton) */
    private function __clone() {}
}
