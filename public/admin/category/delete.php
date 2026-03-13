<?php
/**
 * 分类管理：删除（无子分类且无商品关联时才可删）
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /admin/category/');
    exit;
}

$pdo = Db::get();
$hasChildren = $pdo->prepare('SELECT 1 FROM category WHERE parent_id = ? LIMIT 1');
$hasChildren->execute([$id]);
$hasProducts = $pdo->prepare('SELECT 1 FROM product WHERE category_id = ? LIMIT 1');
$hasProducts->execute([$id]);

if ($hasChildren->fetch()) {
    header('Location: /admin/category/?err=children');
    exit;
}
if ($hasProducts->fetch()) {
    header('Location: /admin/category/?err=products');
    exit;
}

$pdo->prepare('DELETE FROM category WHERE id = ?')->execute([$id]);
header('Location: /admin/category/?ok=1');
exit;
