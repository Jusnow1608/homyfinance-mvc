<?php

declare(strict_types=1);

namespace App\Models;

final class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id AS user_id, username, email, password FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function emailTaken(string $email, int $exceptUserId): bool
    {
        $statement = $this->db->prepare(
            'SELECT 1 FROM users WHERE email = :email AND id <> :user_id LIMIT 1'
        );
        $statement->execute(['email' => $email, 'user_id' => $exceptUserId]);
        return (bool) $statement->fetchColumn();
    }

    public function register(string $username, string $email, string $password): int
    {
        $this->db->beginTransaction();
        try {
            $statement = $this->db->prepare(
                'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)'
            );
            $statement->execute([
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
            $userId = (int) $this->db->lastInsertId();

            $defaults = [
                'incomes_category_assigned_to_users' => ['Paycheck', 'Investments', 'Passive income', 'Another'],
                'expenses_category_assigned_to_users' => [
                    'Food', 'Fuel', 'City transport', 'Taxi', 'Fun', 'Health', 'Clothes', 'Hygiene',
                    'Kids', 'Recreation', 'Travel', 'Savings', 'For pension', 'Debt repayment',
                    'Presents', 'Another'
                ],
                'payment_methods_assigned_to_users' => ['Debit card', 'Cash', 'Credit card']
            ];
            $nameColumns = [
                'incomes_category_assigned_to_users' => 'name',
                'expenses_category_assigned_to_users' => 'name',
                'payment_methods_assigned_to_users' => 'name'
            ];

            foreach ($defaults as $table => $names) {
                $insert = $this->db->prepare(
                    "INSERT INTO {$table} (user_id, {$nameColumns[$table]}) VALUES (:user_id, :name)"
                );
                foreach ($names as $name) {
                    $insert->execute(['user_id' => $userId, 'name' => $name]);
                }
            }

            $this->db->commit();
            return $userId;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function updateProfile(int $userId, string $username, string $email): bool
    {
        $statement = $this->db->prepare(
            'UPDATE users SET username = :username, email = :email WHERE id = :user_id'
        );
        $statement->execute(['username' => $username, 'email' => $email, 'user_id' => $userId]);

        return true;
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        $statement = $this->db->prepare('SELECT password FROM users WHERE id = :user_id');
        $statement->execute(['user_id' => $userId]);
        $passwordHash = $statement->fetchColumn();
        if (!is_string($passwordHash) || !password_verify($currentPassword, $passwordHash)) {
            return false;
        }

        $update = $this->db->prepare('UPDATE users SET password = :password WHERE id = :user_id');
        $update->execute([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'user_id' => $userId
        ]);

        return $update->rowCount() > 0;
    }
}
