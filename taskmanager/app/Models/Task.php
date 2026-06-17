<?php

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Task (Model)
 *
 * Camada "M" do MVC. Concentra o CRUD COMPLETO das tarefas:
 *   - create  (INSERT  / inserção)
 *   - allByUser e find (SELECT / seleção)
 *   - update  (UPDATE  / atualização)
 *   - delete  (DELETE  / remoção)
 *
 * Todas as queries usam prepared statements (proteção contra SQL Injection)
 * e filtram por user_id, para um usuário nunca ver/alterar tarefa de outro.
 */
class Task
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** SELECT: todas as tarefas de um usuário */
    public function allByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM tasks WHERE user_id = :uid ORDER BY created_at DESC'
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    /** SELECT: uma tarefa específica do usuário */
    public function find(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM tasks WHERE id = :id AND user_id = :uid LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        $task = $stmt->fetch();
        return $task ?: null;
    }

    /** INSERT: cria uma nova tarefa */
    public function create(int $userId, string $title, string $description, string $status): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (user_id, title, description, status)
             VALUES (:uid, :title, :description, :status)'
        );
        $stmt->execute([
            'uid'         => $userId,
            'title'       => $title,
            'description' => $description,
            'status'      => $status,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** UPDATE: atualiza uma tarefa existente */
    public function update(int $id, int $userId, string $title, string $description, string $status): void
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks
                SET title = :title, description = :description, status = :status
              WHERE id = :id AND user_id = :uid'
        );
        $stmt->execute([
            'title'       => $title,
            'description' => $description,
            'status'      => $status,
            'id'          => $id,
            'uid'         => $userId,
        ]);
    }

    /** DELETE: remove uma tarefa */
    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :uid');
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }
}
