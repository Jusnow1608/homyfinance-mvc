<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\PaymentMethod;
use App\Services\ValidatorService;

final class ExpenseController extends BaseController
{
    public function __construct(
        \Framework\TemplateEngine $view,
        private Expense $expenses,
        private ExpenseCategory $categories,
        private PaymentMethod $paymentMethods,
        private ValidatorService $validator
    ) {
        parent::__construct($view);
    }

    public function createForm(): void
    {
        $this->showForm();
    }

    public function editForm(array $params): void
    {
        $expense = $this->expenses->find($this->userId(), (int) $params['id']);
        if (!$expense) {
            http_response_code(404);
            echo 'Expense not found.';
            return;
        }
        $this->showForm($expense);
    }

    public function create(): void
    {
        [$errors, $input] = $this->validator->transaction($_POST, 'expense_date');
        $this->flash('old', $input + [
            'category_id' => $_POST['category_id'] ?? '',
            'payment_method_id' => $_POST['payment_method_id'] ?? ''
        ]);
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        $paymentMethodId = filter_var($_POST['payment_method_id'] ?? null, FILTER_VALIDATE_INT);

        if ($errors !== [] || !$categoryId || !$paymentMethodId) {
            $this->flash('error', implode(' ', $errors) ?: 'Select an expense category and payment method.');
            redirectTo('/expense');
        }

        if (!$this->expenses->create(
            $this->userId(),
            $categoryId,
            $paymentMethodId,
            $input['amount'],
            $input['expense_date'],
            $input['comment']
        )) {
            $this->flash('error', 'Select active options belonging to your account.');
            redirectTo('/expense');
        }

        $this->forgetOldInput();
        $this->flash('success', 'Expense added successfully.');
        redirectTo('/expense');
    }

    public function update(array $params): void
    {
        $userId = $this->userId();
        $expenseId = (int) $params['id'];
        if (!$this->expenses->find($userId, $expenseId)) {
            http_response_code(404);
            echo 'Expense not found.';
            return;
        }
        [$errors, $input] = $this->validator->transaction($_POST, 'expense_date');
        $this->flash('old', $input + [
            'category_id' => $_POST['category_id'] ?? '',
            'payment_method_id' => $_POST['payment_method_id'] ?? ''
        ]);
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        $paymentMethodId = filter_var($_POST['payment_method_id'] ?? null, FILTER_VALIDATE_INT);

        if ($errors !== [] || !$categoryId || !$paymentMethodId) {
            $this->flash('error', implode(' ', $errors) ?: 'Select an expense category and payment method.');
            redirectTo('/expense/' . $expenseId . '/edit');
        }
        if (!$this->expenses->update(
            $userId,
            $expenseId,
            $categoryId,
            $paymentMethodId,
            $input['amount'],
            $input['expense_date'],
            $input['comment']
        )) {
            $this->flash('error', 'The expense could not be updated. Check that the selected options are active.');
            redirectTo('/expense/' . $expenseId . '/edit');
        }
        $this->forgetOldInput();
        $this->flash('success', 'Expense updated successfully.');
        redirectTo('/expense');
    }

    public function delete(array $params): void
    {
        if (!$this->expenses->delete($this->userId(), (int) $params['id'])) {
            http_response_code(404);
            echo 'Expense not found.';
            return;
        }
        $this->flash('success', 'Expense deleted successfully.');
        redirectTo('/expense');
    }

    private function showForm(?array $expense = null): void
    {
        $userId = $this->userId();
        $this->render('expense.php', [
            'categories' => $this->categories->allForUser($userId, true),
            'paymentMethods' => $this->paymentMethods->allForUser($userId, true),
            'transactions' => $this->expenses->allForUser($userId),
            'expense' => $expense
        ]);
    }

    private function userId(): int
    {
        return (int) $_SESSION['user_id'];
    }
}
