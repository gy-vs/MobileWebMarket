<?php
/**
 * 商品管理：删除
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /admin/product/');
    exit;
}

$pdo = Db::get();
$pdo->prepare('DELETE FROM cart WHERE product_id = ?')->execute([$id]);
$pdo->prepare('DELETE FROM order_item WHERE product_id = ?')->execute([$id]);
$pdo->prepare('DELETE FROM product WHERE id = ?')->execute([$id]);
header('Location: /admin/product/?ok=1');
exit;
