
<?php

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/Auth.php';

class UserController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function profile(): void
    {
        $user = Auth::user();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            } else {
                $existingUser = $this->model->findByEmail($email);

                if (
                    $existingUser &&
                    (int) $existingUser['id'] !== (int) $user['id']
                ) {
                    $errors[] = 'This email is already in use.';
                }
            }

            if (empty($errors)) {
                $this->model->updateEmail(
                    (int) $user['id'],
                    $email
                );

                $_SESSION['email'] = $email;

                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Profile updated successfully.'
                ];

                header('Location: index.php?route=profile');
                exit;
            }

            $user['email'] = $email;
        }

        $pageTitle = 'My Profile';
        $view = __DIR__ . '/../views/user/profile.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function changePassword(): void
    {
        $user = Auth::user();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (!password_verify($currentPassword, $user['password'])) {
                $errors[] = 'Current password is incorrect.';
            }

            if (strlen($newPassword) < 8) {
                $errors[] = 'New password must be at least 8 characters.';
            }

            if ($newPassword !== $confirmPassword) {
                $errors[] = 'New passwords do not match.';
            }

            if ($currentPassword === $newPassword) {
                $errors[] = 'New password must be different from the current password.';
            }

            if (empty($errors)) {
                $hashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                $this->model->updatePassword(
                    (int) $user['id'],
                    $hashedPassword
                );

                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Password changed successfully.'
                ];

                header('Location: index.php?route=profile');
                exit;
            }
        }

        $pageTitle = 'Change Password';
        $view = __DIR__ . '/../views/user/change-password.php';

        require __DIR__ . '/../views/layout.php';
    }
}
