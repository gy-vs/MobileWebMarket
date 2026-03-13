<?php
/**
 * 应用引导：加载配置与自动加载（后续可接 Composer autoload）
 */
declare(strict_types=1);

(function () {
    $base = dirname(__DIR__);
    if (file_exists($base . '/vendor/autoload.php')) {
        require $base . '/vendor/autoload.php';
    }
    $configPath = $base . '/config/database.php';
    if (!file_exists($configPath) && file_exists($base . '/config/database.php.example')) {
        copy($base . '/config/database.php.example', $configPath);
    }
    require_once $base . '/app/Db.php';
    require_once $base . '/app/AdminAuth.php';
    require_once $base . '/app/UserAuth.php';
})();
