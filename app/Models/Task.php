<?php

declare(strict_types=1);

class Task extends Model
{
    public function all() : array {
        $sql = "
            SELECT 
                id, 
                title, 
                description, 
                status, 
                created_at, 
                updated_at 
            FROM tasks 
            ORDER BY id DESC
        ";
        $statement = $this->db->query($sql);

        return $statement->fetchAll();
    }

    public function find(int $id) : ?array {
        $sql = "
            SELECT 
                id, 
                title, 
                description, 
                status, 
                created_at, 
                updated_at 
            FROM tasks 
            WHERE id = :id 
            LIMIT 1
        ";
        $statement = $this->db->prepare($sql);

        $statement->execute([
            "id" => $id
        ]);
        $task = $statement->fetch();

        return $task ?: null;
    }

    public function create(array $data) : int {
        $sql = "
            INSERT INTO tasks (
                title, 
                description, 
                status
            ) VALUES (
                :title, 
                :description, 
                :status
            )
        ";
        $statement = $this->db->prepare($sql);

        $statement->execute([
            "title" => $data["title"],
            "description" => $data["description"],
            "status" => $data["status"],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data) : bool {
        $sql = "
            UPDATE tasks 
            SET 
                title = :title, 
                description = :description, 
                status = :status
            WHERE id = :id
        ";
        $statement = $this->db->prepare($sql);

        return $statement->execute([
            "id" => $id,
            "title" => $data["title"],
            "description" => $data["description"],
            "status" => $data["status"],
        ]);
    }

    public function delete(int $id) : bool {
        $sql = "
            DELETE FROM tasks 
            WHERE id = :id
        ";
        $statement = $this->db->prepare($sql);

        return $statement->execute([
            "id" => $id
        ]);
    }
}

?>