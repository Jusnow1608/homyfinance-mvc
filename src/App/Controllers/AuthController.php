<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\ValidatorService;

final class AuthController extends BaseController
{
    public function __construct(
        \Framework\TemplateEngine $view,
        private User $users,
        private ValidatorService $validator
    ) {
        parent::__construct($view);
    }

    public function loginForm(): void
    {
        $this->render('login.php');
    }

    public function login(): void
    {
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $this->flash('old', ['email' => $email]);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $this->flash('error', 'Please enter a valid email address and password.');
            redirectTo('/login');
        }

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            $this->flash('error', 'Invalid email or password.');
            redirectTo('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        unset($_SESSION['flash']);
        redirectTo('/');
    }

    public function registerForm(): void
    {
        $this->render('register.php');
    }

    public function register(): void
    {
        [$errors, $input] = $this->validator->registration($_POST);
        $this->flash('old', $input);
        if ($errors !== []) {
            $this->flash('error', implode(' ', $errors));
            redirectTo('/register');
        }

        if ($this->users->findByEmail($input['email'])) {
            $this->flash('error', 'An account with this email already exists.');
            redirectTo('/register');
        }

        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $this->users->register($input['username'], $input['email'], $password);
        $this->forgetOldInput();
        $this->flash('success', 'Account created successfully. You can now log in.');
        redirectTo('/login');
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirectTo('/login');
    }
}
