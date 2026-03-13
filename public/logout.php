<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::logout();
header('Location: /');
exit;
