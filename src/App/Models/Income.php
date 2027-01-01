<?php

declare(strict_types=1);

namespace App\Models;

final class Income extends Model
{
    public function __construct(\PDO $db, private IncomeCategory $categories)
    {
        parent::__construct($db);
    }

    public function allForUser(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT i.id AS income_id, i.amount, i.date_of_income AS income_date, i.income_comment,
                    i.income_category_assigned_to_user_id AS income_category_id,
                    c.name AS income_category_name
             FROM incomes i
             JOIN incomes_category_assigned_to_users c
               ON c.id = i.income_category_assigned_to_user_id AND c.user_id = i.user_id
             WHERE i.user_id = :user_id
             ORDER BY i.date_of_income DESC, i.id DESC LIMIT 100'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function find(int $userId, int $incomeId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id AS income_id, income_category_assigned_to_user_id AS income_category_id,
                    amount, date_of_income AS income_date, income_comment
             FROM incomes WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute(['id' => $incomeId, 'user_id' => $userId]);
        $income = $statement->fetch();
        return $income ?: null;
    }

    public function create(int $userId, int $categoryId, string $amount, string $date, string $comment): bool
    {
        if (!$this->categories->ownsActive($userId, $categoryId)) {
            return false;
        }

        $statement = $this->db->prepare(
            'INSERT INTO incomes
             (user_id, income_category_assigned_to_user_id, amount, date_of_income, income_comment)
             VALUES (:user_id, :category_id, :amount, :income_date, :comment)'
        );
        return $statement->execute([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'amount' => $amount,
            'income_date' => $date,
            'comment' => $comment
        ]);
    }

    public function update(
        int $userId,
        int $incomeId,
        int $categoryId,
        string $amount,
        string $date,
        string $comment
    ): bool {
        if (!$this->categories->ownsActive($userId, $categoryId)) {
            return false;
        }

        $statement = $this->db->prepare(
            'UPDATE incomes SET income_category_assigned_to_user_id = :category_id, amount = :amount,
                    date_of_income = :income_date, income_comment = :comment
             WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'category_id' => $categoryId,
            'amount' => $amount,
            'income_date' => $date,
            'comment' => $comment,
            'id' => $incomeId,
            'user_id' => $userId
        ]);
        return $statement->rowCount() > 0 || $this->find($userId, $incomeId) !== null;
    }

    public function delete(int $userId, int $incomeId): bool
    {
        $statement = $this->db->prepare(
            'DELETE FROM incomes WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute(['id' => $incomeId, 'user_id' => $userId]);
        return $statement->rowCount() > 0;
    }

    public function summaryByCategory(int $userId, string $startDate, string $endDate): array
    {
        $statement = $this->db->prepare(
            'SELECT c.name AS category_name, SUM(i.amount) AS total_amount
             FROM incomes i
             JOIN incomes_category_assigned_to_users c
               ON c.id = i.income_category_assigned_to_user_id AND c.user_id = i.user_id
             WHERE i.user_id = :user_id AND i.date_of_income BETWEEN :start_date AND :end_date
             GROUP BY c.id, c.name
             ORDER BY total_amount DESC'
        );
        $statement->execute([
            'user_id' => $userId,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        return $statement->fetchAll();
    }
}
