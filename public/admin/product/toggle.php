<?php
/**
 * 商品管理：上架/下架切换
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
$stmt = $pdo->prepare('SELECT status FROM product WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
    $newStatus = (int) $row['status'] ? 0 : 1;
    $pdo->prepare('UPDATE product SET status = ? WHERE id = ?')->execute([$newStatus, $id]);
}
header('Location: /admin/product/?ok=1');
exit;
