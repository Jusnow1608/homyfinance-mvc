<?php

declare(strict_types=1);

namespace App\Models;

abstract class AbstractUserDictionary extends Model
{
    protected const TABLE = '';
    protected const ID_COLUMN = '';
    protected const NAME_COLUMN = '';

    public function allForUser(int $userId, bool $activeOnly = false): array
    {
        $statement = $this->db->prepare(
            'SELECT ' . static::ID_COLUMN . ' AS id, ' . static::NAME_COLUMN . ' AS name
             FROM ' . static::TABLE . ' WHERE user_id = :user_id
             ORDER BY ' . static::NAME_COLUMN
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function create(int $userId, string $name): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO ' . static::TABLE . ' (user_id, ' . static::NAME_COLUMN . ')
             VALUES (:user_id, :name)'
        );
        $statement->execute(['user_id' => $userId, 'name' => $name]);
    }

    public function nameExists(int $userId, string $name, ?int $exceptId = null): bool
    {
        $sql = 'SELECT 1 FROM ' . static::TABLE . ' WHERE user_id = :user_id
                AND ' . static::NAME_COLUMN . ' = :name';
        $params = ['user_id' => $userId, 'name' => $name];
        if ($exceptId !== null) {
            $sql .= ' AND ' . static::ID_COLUMN . ' <> :id';
            $params['id'] = $exceptId;
        }

        $statement = $this->db->prepare($sql . ' LIMIT 1');
        $statement->execute($params);
        return (bool) $statement->fetchColumn();
    }

    public function rename(int $userId, int $id, string $name): bool
    {
        $statement = $this->db->prepare(
            'UPDATE ' . static::TABLE . ' SET ' . static::NAME_COLUMN . ' = :name
             WHERE ' . static::ID_COLUMN . ' = :id AND user_id = :user_id'
        );
        $statement->execute(['name' => $name, 'id' => $id, 'user_id' => $userId]);
        return $statement->rowCount() > 0 || $this->ownsActive($userId, $id);
    }

    public function deactivate(int $userId, int $id): bool
    {
        $statement = $this->db->prepare(
            'DELETE FROM ' . static::TABLE . '
             WHERE ' . static::ID_COLUMN . ' = :id AND user_id = :user_id'
        );
        try {
            $statement->execute(['id' => $id, 'user_id' => $userId]);
        } catch (\PDOException $exception) {
            return false;
        }
        return $statement->rowCount() > 0;
    }

    public function ownsActive(int $userId, int $id): bool
    {
        $statement = $this->db->prepare(
            'SELECT 1 FROM ' . static::TABLE . ' WHERE ' . static::ID_COLUMN . ' = :id
             AND user_id = :user_id'
        );
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return (bool) $statement->fetchColumn();
    }
}
