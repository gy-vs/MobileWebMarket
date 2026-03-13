<?php
/**
 * 数据库连接（PDO），供各模块使用
 */
declare(strict_types=1);

class Db
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $base = dirname(__DIR__);
            $configPath = $base . '/config/database.php';
            if (!file_exists($configPath) && file_exists($base . '/config/database.php.example')) {
                copy($base . '/config/database.php.example', $configPath);
            }
            $config = require $configPath;
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['database'],
                $config['charset']
            );
            self::$pdo = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::$pdo->exec('SET NAMES utf8mb4');
        }
        return self::$pdo;
    }
}
