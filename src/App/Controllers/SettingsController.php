<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ExpenseCategory;
use App\Models\IncomeCategory;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\ValidatorService;

final class SettingsController extends BaseController
{
    public function __construct(
        \Framework\TemplateEngine $view,
        private User $users,
        private IncomeCategory $incomeCategories,
        private ExpenseCategory $expenseCategories,
        private PaymentMethod $paymentMethods,
        private ValidatorService $validator
    ) {
        parent::__construct($view);
    }

    public function index(): void
    {
        $this->render('settings.php', [
            'incomeCategories' => $this->incomeCategories->allForUser($this->userId()),
            'expenseCategories' => $this->expenseCategories->allForUser($this->userId()),
            'paymentMethods' => $this->paymentMethods->allForUser($this->userId()),
            'profile' => ['username' => $_SESSION['username'], 'email' => $_SESSION['email']]
        ]);
    }

    public function updateProfile(): void
    {
        [$errors, $profile] = $this->validator->profile($_POST);
        if ($errors !== []) {
            $this->flash('error', implode(' ', $errors));
            redirectTo('/settings');
        }
        if ($this->users->emailTaken($profile['email'], $this->userId())) {
            $this->flash('error', 'An account with this email already exists.');
            redirectTo('/settings');
        }

        $this->users->updateProfile($this->userId(), $profile['username'], $profile['email']);
        $_SESSION['username'] = $profile['username'];
        $_SESSION['email'] = $profile['email'];
        $this->flash('success', 'Profile updated successfully.');
        redirectTo('/settings');
    }

    public function changePassword(): void
    {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        if (
            strlen($new) < 8 || strlen($new) > 72
            || !preg_match('/[a-z]/', $new)
            || !preg_match('/[A-Z]/', $new)
            || !preg_match('/[0-9]/', $new)
            || !preg_match('/[\W_]/', $new)
            || $new !== $confirm
        ) {
            $this->flash('error', 'Enter a valid password and make sure both new passwords match.');
            redirectTo('/settings');
        }
        if (!$this->users->changePassword($this->userId(), $current, $new)) {
            $this->flash('error', 'The current password is incorrect.');
            redirectTo('/settings');
        }
        $this->flash('success', 'Password updated successfully.');
        redirectTo('/settings');
    }

    public function createDictionaryEntry(array $params): void
    {
        $dictionary = $this->dictionary((string) $params['type']);
        if ($dictionary === null) {
            http_response_code(404);
            echo 'Settings not found.';
            return;
        }
        $name = $this->validator->dictionaryName($_POST);
        if ($name === null) {
            $this->flash('error', 'Enter a name of 1 to 50 characters.');
            redirectTo('/settings');
        }
        if ($dictionary->nameExists($this->userId(), $name)) {
            $this->flash('error', 'That name is already in use.');
            redirectTo('/settings');
        }
        $dictionary->create($this->userId(), $name);
        $this->flash('success', 'Setting added successfully.');
        redirectTo('/settings');
    }

    public function renameDictionaryEntry(array $params): void
    {
        $dictionary = $this->dictionary((string) $params['type']);
        if ($dictionary === null) {
            http_response_code(404);
            echo 'Settings not found.';
            return;
        }
        $name = $this->validator->dictionaryName($_POST);
        $userId = $this->userId();
        $id = (int) $params['id'];
        if (
            $name === null
            || $dictionary->nameExists($userId, $name, $id)
            || !$dictionary->rename($userId, $id, $name)
        ) {
            $this->flash('error', 'The setting could not be updated.');
            redirectTo('/settings');
        }
        $this->flash('success', 'Setting updated successfully.');
        redirectTo('/settings');
    }

    public function deactivateDictionaryEntry(array $params): void
    {
        $dictionary = $this->dictionary((string) $params['type']);
        if ($dictionary === null) {
            http_response_code(404);
            echo 'Settings not found.';
            return;
        }
        if (!$dictionary->deactivate($this->userId(), (int) $params['id'])) {
            $this->flash('error', 'The setting could not be deactivated.');
            redirectTo('/settings');
        }
        $this->flash('success', 'Setting deactivated successfully.');
        redirectTo('/settings');
    }

    private function dictionary(string $type): IncomeCategory|ExpenseCategory|PaymentMethod|null
    {
        return match ($type) {
            'income-category' => $this->incomeCategories,
            'expense-category' => $this->expenseCategories,
            'payment-method' => $this->paymentMethods,
            default => null
        };
    }

    private function userId(): int
    {
        return (int) $_SESSION['user_id'];
    }
}
