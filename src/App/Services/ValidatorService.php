<?php

declare(strict_types=1);

namespace App\Services;

final class ValidatorService
{
    public function registration(array $input): array
    {
        $username = $this->stringValue($input['username'] ?? '');
        $email = $this->stringValue($input['email'] ?? '');
        $password = $this->stringValue($input['password'] ?? '');
        $errors = [];

        if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
            $errors[] = 'Name must be between 3 and 50 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (
            strlen($password) < 8 || strlen($password) > 72
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[0-9]/', $password)
            || !preg_match('/[\W_]/', $password)
        ) {
            $errors[] = 'Password must be 8-72 characters and include lowercase, uppercase, a number, and a special character.';
        }

        return [$errors, ['username' => $username, 'email' => $email]];
    }

    public function profile(array $input): array
    {
        $username = $this->stringValue($input['username'] ?? '');
        $email = $this->stringValue($input['email'] ?? '');
        $errors = [];

        if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
            $errors[] = 'Name must be between 3 and 50 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $errors[] = 'Please enter a valid email address.';
        }

        return [$errors, ['username' => $username, 'email' => $email]];
    }

    public function transaction(array $input, string $dateField): array
    {
        $amount = str_replace(',', '.', $this->stringValue($input['amount'] ?? ''));
        $date = $this->stringValue($input[$dateField] ?? '');
        $comment = $this->stringValue($input['comment'] ?? '');
        $errors = [];

        if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $amount) || (float) $amount <= 0) {
            $errors[] = 'Enter an amount greater than 0 with at most 2 decimal places.';
        }

        $dateObject = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
            $errors[] = 'Please select a valid date.';
        } elseif ($dateObject > new \DateTimeImmutable('today')) {
            $errors[] = 'Transaction date cannot be in the future.';
        }
        if (mb_strlen($comment) > 50) {
            $errors[] = 'Comment cannot exceed 50 characters.';
        }

        return [$errors, ['amount' => $amount, $dateField => $date, 'comment' => $comment]];
    }

    public function dictionaryName(array $input): ?string
    {
        $name = $this->stringValue($input['name'] ?? '');
        return $name !== '' && mb_strlen($name) <= 50 ? $name : null;
    }

    private function stringValue(mixed $value): string
    {
        return is_string($value) || is_numeric($value) ? trim((string) $value) : '';
    }
}
