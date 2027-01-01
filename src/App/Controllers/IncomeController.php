<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Income;
use App\Models\IncomeCategory;
use App\Services\ValidatorService;

final class IncomeController extends BaseController
{
    public function __construct(
        \Framework\TemplateEngine $view,
        private Income $incomes,
        private IncomeCategory $categories,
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
        $income = $this->incomes->find($this->userId(), (int) $params['id']);
        if (!$income) {
            http_response_code(404);
            echo 'Income not found.';
            return;
        }
        $this->showForm($income);
    }

    public function create(): void
    {
        [$errors, $input] = $this->validator->transaction($_POST, 'income_date');
        $this->flash('old', $input + ['category_id' => $_POST['category_id'] ?? '']);
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);

        if ($errors !== [] || !$categoryId) {
            $this->flash('error', implode(' ', $errors) ?: 'Select an income category.');
            redirectTo('/income');
        }

        if (!$this->incomes->create($this->userId(), $categoryId, $input['amount'], $input['income_date'], $input['comment'])) {
            $this->flash('error', 'Select an active income category belonging to your account.');
            redirectTo('/income');
        }

        $this->forgetOldInput();
        $this->flash('success', 'Income added successfully.');
        redirectTo('/income');
    }

    public function update(array $params): void
    {
        $userId = $this->userId();
        $incomeId = (int) $params['id'];
        if (!$this->incomes->find($userId, $incomeId)) {
            http_response_code(404);
            echo 'Income not found.';
            return;
        }
        [$errors, $input] = $this->validator->transaction($_POST, 'income_date');
        $this->flash('old', $input + ['category_id' => $_POST['category_id'] ?? '']);
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);

        if ($errors !== [] || !$categoryId) {
            $this->flash('error', implode(' ', $errors) ?: 'Select an income category.');
            redirectTo('/income/' . $incomeId . '/edit');
        }

        if (!$this->incomes->update($userId, $incomeId, $categoryId, $input['amount'], $input['income_date'], $input['comment'])) {
            $this->flash('error', 'The income could not be updated. Check that the selected category is active.');
            redirectTo('/income/' . $incomeId . '/edit');
        }
        $this->forgetOldInput();
        $this->flash('success', 'Income updated successfully.');
        redirectTo('/income');
    }

    public function delete(array $params): void
    {
        if (!$this->incomes->delete($this->userId(), (int) $params['id'])) {
            http_response_code(404);
            echo 'Income not found.';
            return;
        }
        $this->flash('success', 'Income deleted successfully.');
        redirectTo('/income');
    }

    private function showForm(?array $income = null): void
    {
        $userId = $this->userId();
        $this->render('income.php', [
            'categories' => $this->categories->allForUser($userId, true),
            'transactions' => $this->incomes->allForUser($userId),
            'income' => $income
        ]);
    }

    private function userId(): int
    {
        return (int) $_SESSION['user_id'];
    }
}
