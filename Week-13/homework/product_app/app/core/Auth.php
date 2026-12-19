<?php

require_once __DIR__ . '/../models/UserModel.php';

class Auth
{
    private static function model(): UserModel
    {
        return new UserModel();
    }

    public static function check(): bool
    {
        if (isset($_SESSION['user_id'])) {
            return true;
        }

        if (empty($_COOKIE['remember_me'])) {
            return false;
        }

        $token = $_COOKIE['remember_me'];
        $tokenHash = hash('sha256', $token);

        $user = self::model()->findByRememberToken($tokenHash);

        if (!$user) {
            self::clearCookie();
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];

        self::createRememberToken((int) $user['id']);

        return true;
    }

    public static function login(array $user, bool $remember = false): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];

        if ($remember) {
            self::createRememberToken((int) $user['id']);
        } else {
            self::model()->clearRememberToken((int) $user['id']);
            self::clearCookie();
        }
    }

    private static function createRememberToken(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expires = time() + (30 * 24 * 60 * 60);

        self::model()->saveRememberToken(
            $userId,
            $tokenHash,
            date('Y-m-d H:i:s', $expires)
        );

        setcookie('remember_me', $token, [
            'expires' => $expires,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS'])
                && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    public static function logout(): void
    {
        if (isset($_SESSION['user_id'])) {
            self::model()->clearRememberToken(
                (int) $_SESSION['user_id']
            );
        }

        self::clearCookie();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax'
            ]);
        }

        session_destroy();
    }

    private static function clearCookie(): void
    {
        setcookie('remember_me', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS'])
                && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        unset($_COOKIE['remember_me']);
    }

    public static function user(): array|false
    {
        if (!isset($_SESSION['user_id'])) {
            return false;
        }

        return self::model()->findById(
            (int) $_SESSION['user_id']
        );
    }
}
