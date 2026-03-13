<?php
/**
 * 后台管理员会话：登录、登出、校验
 */
declare(strict_types=1);

class AdminAuth
{
    private const SESSION_KEY_ID = 'admin_id';
    private const SESSION_KEY_USERNAME = 'admin_username';

    public static function init(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(string $username, string $password): bool
    {
        self::init();
        $pdo = Db::get();
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admin WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || !password_verify($password, $row['password_hash'])) {
            return false;
        }
        $_SESSION[self::SESSION_KEY_ID] = (int) $row['id'];
        $_SESSION[self::SESSION_KEY_USERNAME] = $row['username'];
        return true;
    }

    public static function logout(): void
    {
        self::init();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], (bool) $p['secure'], true);
        }
        session_destroy();
    }

    public static function isLoggedIn(): bool
    {
        self::init();
        return isset($_SESSION[self::SESSION_KEY_ID]);
    }

    /** @return array{id: int, username: string}|null */
    public static function getAdmin(): ?array
    {
        self::init();
        if (!isset($_SESSION[self::SESSION_KEY_ID])) {
            return null;
        }
        return [
            'id' => (int) $_SESSION[self::SESSION_KEY_ID],
            'username' => (string) $_SESSION[self::SESSION_KEY_USERNAME],
        ];
    }

    /** 未登录则重定向到登录页并退出 */
    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: /admin/login.php');
            exit;
        }
    }
}
