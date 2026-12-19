
<?php

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/Auth.php';

class AuthController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function register(): void
    {
        $errors = [];

        $old = [
            'username' => '',
            'email' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $old = [
                'username' => $username,
                'email' => $email
            ];

            if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
                $errors[] = 'Username must contain 3-30 letters, numbers, or underscores.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            }

            if (strlen($password) < 8) {
                $errors[] = 'Password must be at least 8 characters.';
            }

            if ($password !== $confirm) {
                $errors[] = 'Passwords do not match.';
            }

            if (
                preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)
                && $this->model->findByUsername($username)
            ) {
                $errors[] = 'Username is already taken.';
            }

            if (
                filter_var($email, FILTER_VALIDATE_EMAIL)
                && $this->model->findByEmail($email)
            ) {
                $errors[] = 'Email is already registered.';
            }

            if (empty($errors)) {
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $this->model->create(
                    $username,
                    $email,
                    $hashedPassword
                );

                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Registration successful. Please log in.'
                ];

                header('Location: index.php?route=login');
                exit;
            }
        }

        $pageTitle = 'Register';
        $view = __DIR__ . '/../views/auth/register.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function login(): void
    {
        $errors = [];
        $identity = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identity = trim($_POST['identity'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember_me']);

            $user = $this->model->findByUsernameOrEmail($identity);

            if (
                $user &&
                password_verify($password, $user['password'])
            ) {
                Auth::login($user, $remember);

                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Login successful. Welcome back!'
                ];

                header('Location: index.php?route=products');
                exit;
            }

            $errors[] = 'Invalid username/email or password.';
        }

        $pageTitle = 'Login';
        $view = __DIR__ . '/../views/auth/login.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function logout(): void
    {
        Auth::logout();

        session_start();

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'You have been logged out.'
        ];

        header('Location: index.php?route=login');
        exit;
    }
}
