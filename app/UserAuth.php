<?php
/**
 * 前台用户会话：登录、注册、登出、校验
 */
declare(strict_types=1);

class UserAuth
{
    private const SESSION_KEY_ID = 'user_id';
    private const SESSION_KEY_NICKNAME = 'user_nickname';
    private const SESSION_KEY_USERNAME = 'user_username';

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
        $stmt = $pdo->prepare('SELECT id, nickname, username, password_hash FROM user WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || !password_verify($password, $row['password_hash'])) {
            return false;
        }
        $_SESSION[self::SESSION_KEY_ID] = (int) $row['id'];
        $_SESSION[self::SESSION_KEY_NICKNAME] = $row['nickname'] ?? '';
        $_SESSION[self::SESSION_KEY_USERNAME] = $row['username'] ?? '';
        return true;
    }

    public static function register(string $username, string $password, string $nickname = ''): ?string
    {
        self::init();
        $username = trim($username);
        if ($username === '') {
            return '请填写账号';
        }
        if (strlen($username) < 3) {
            return '账号至少 3 个字符';
        }
        if (strlen($password) < 6) {
            return '密码至少 6 位';
        }
        $pdo = Db::get();
        $stmt = $pdo->prepare('SELECT 1 FROM user WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            return '该账号已被注册';
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare('INSERT INTO user (username, password_hash, nickname) VALUES (?, ?, ?)')->execute([$username, $hash, trim($nickname) ?: null]);
        return null;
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

    public static function getUserId(): int
    {
        self::init();
        return (int) ($_SESSION[self::SESSION_KEY_ID] ?? 0);
    }

    /** @return array{id: int, nickname: string, username: string}|null */
    public static function getUser(): ?array
    {
        self::init();
        if (!isset($_SESSION[self::SESSION_KEY_ID])) {
            return null;
        }
        return [
            'id' => (int) $_SESSION[self::SESSION_KEY_ID],
            'nickname' => (string) ($_SESSION[self::SESSION_KEY_NICKNAME] ?? ''),
            'username' => (string) ($_SESSION[self::SESSION_KEY_USERNAME] ?? ''),
        ];
    }

    public static function requireLogin(): bool
    {
        if (!self::isLoggedIn()) {
            header('Location: /login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
            exit;
        }
        return true;
    }
}
