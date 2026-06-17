<?php

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * User (Model)
 *
 * Camada "M" do MVC. Responsável por tudo relacionado a usuários no banco.
 * Usa o Singleton (Database) para pegar a conexão.
 *
 * Observação: as classes Model funcionam como "Repositories" — isolam
 * todo o acesso ao banco, deixando os Controllers limpos.
 */
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Busca um usuário pelo e-mail (usado no login e para evitar duplicado) */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /** Cria um novo usuário. $passwordHash já vem com bcrypt aplicado. */
    public function create(string $name, string $email, string $passwordHash): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
        );
        $stmt->execute([
            'name'     => $name,
            'email'    => $email,
            'password' => $passwordHash,
        ]);
        return (int) $this->db->lastInsertId();
    }
}
