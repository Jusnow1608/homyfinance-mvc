<?php

declare(strict_types=1);

namespace App\Models;

final class Expense extends Model
{
    public function __construct(
        \PDO $db,
        private ExpenseCategory $categories,
        private PaymentMethod $paymentMethods
    ) {
        parent::__construct($db);
    }

    public function allForUser(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT e.id AS expense_id, e.amount, e.date_of_expense AS expense_date, e.expense_comment,
                    e.expense_category_assigned_to_user_id AS expense_category_id,
                    e.payment_method_assigned_to_user_id AS payment_method_id,
                    c.name AS expense_category_name, p.name AS payment_method_name
             FROM expenses e
             JOIN expenses_category_assigned_to_users c
               ON c.id = e.expense_category_assigned_to_user_id AND c.user_id = e.user_id
             JOIN payment_methods_assigned_to_users p
               ON p.id = e.payment_method_assigned_to_user_id AND p.user_id = e.user_id
             WHERE e.user_id = :user_id
             ORDER BY e.date_of_expense DESC, e.id DESC LIMIT 100'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function find(int $userId, int $expenseId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id AS expense_id,
                    expense_category_assigned_to_user_id AS expense_category_id,
                    payment_method_assigned_to_user_id AS payment_method_id,
                    amount, date_of_expense AS expense_date, expense_comment
             FROM expenses WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute(['id' => $expenseId, 'user_id' => $userId]);
        $expense = $statement->fetch();
        return $expense ?: null;
    }

    public function create(
        int $userId,
        int $categoryId,
        int $paymentMethodId,
        string $amount,
        string $date,
        string $comment
    ): bool {
        if (
            !$this->categories->ownsActive($userId, $categoryId)
            || !$this->paymentMethods->ownsActive($userId, $paymentMethodId)
        ) {
            return false;
        }

        $statement = $this->db->prepare(
            'INSERT INTO expenses
             (user_id, expense_category_assigned_to_user_id, payment_method_assigned_to_user_id,
              amount, date_of_expense, expense_comment)
             VALUES (:user_id, :category_id, :payment_method_id, :amount, :expense_date, :comment)'
        );
        return $statement->execute([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'payment_method_id' => $paymentMethodId,
            'amount' => $amount,
            'expense_date' => $date,
            'comment' => $comment
        ]);
    }

    public function update(
        int $userId,
        int $expenseId,
        int $categoryId,
        int $paymentMethodId,
        string $amount,
        string $date,
        string $comment
    ): bool {
        if (
            !$this->categories->ownsActive($userId, $categoryId)
            || !$this->paymentMethods->ownsActive($userId, $paymentMethodId)
        ) {
            return false;
        }

        $statement = $this->db->prepare(
            'UPDATE expenses SET expense_category_assigned_to_user_id = :category_id,
                    payment_method_assigned_to_user_id = :payment_method_id,
                    amount = :amount, date_of_expense = :expense_date, expense_comment = :comment
             WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'category_id' => $categoryId,
            'payment_method_id' => $paymentMethodId,
            'amount' => $amount,
            'expense_date' => $date,
            'comment' => $comment,
            'id' => $expenseId,
            'user_id' => $userId
        ]);
        return $statement->rowCount() > 0 || $this->find($userId, $expenseId) !== null;
    }

    public function delete(int $userId, int $expenseId): bool
    {
        $statement = $this->db->prepare(
            'DELETE FROM expenses WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute(['id' => $expenseId, 'user_id' => $userId]);
        return $statement->rowCount() > 0;
    }

    public function summaryByCategory(int $userId, string $startDate, string $endDate): array
    {
        $statement = $this->db->prepare(
            'SELECT c.name AS category_name, SUM(e.amount) AS total_amount
             FROM expenses e
             JOIN expenses_category_assigned_to_users c
               ON c.id = e.expense_category_assigned_to_user_id AND c.user_id = e.user_id
             WHERE e.user_id = :user_id AND e.date_of_expense BETWEEN :start_date AND :end_date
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
