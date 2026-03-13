<?php
/**
 * 后台登出
 */
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Bootstrap.php';

AdminAuth::logout();
header('Location: /admin/login.php');
exit;
