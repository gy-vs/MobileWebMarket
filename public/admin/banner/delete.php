<?php
/**
 * 轮播图管理：删除
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /admin/banner/');
    exit;
}

Db::get()->prepare('DELETE FROM banner WHERE id = ?')->execute([$id]);
header('Location: /admin/banner/?ok=1');
exit;
