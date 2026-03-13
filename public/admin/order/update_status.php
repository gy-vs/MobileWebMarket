<?php
/**
 * 订单状态更新
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$newStatus = $_POST['status'] ?? $_GET['status'] ?? '';

if ($id <= 0) {
    header('Location: /admin/order/');
    exit;
}

$validStatuses = ['paid', 'shipped', 'completed', 'cancelled'];
if (!in_array($newStatus, $validStatuses, true)) {
    header('Location: /admin/order/detail.php?id=' . $id . '&err=invalid_status');
    exit;
}

$pdo = Db::get();

$stmt = $pdo->prepare('SELECT status FROM `order` WHERE id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: /admin/order/');
    exit;
}

$currentStatus = $order['status'];
$allowedTransitions = [
    'pending' => ['paid', 'cancelled'],
    'paid' => ['shipped', 'cancelled'],
    'shipped' => ['completed'],
    'completed' => [],
    'cancelled' => [],
];

if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [], true)) {
    header('Location: /admin/order/detail.php?id=' . $id . '&err=invalid_transition');
    exit;
}

$pdo->prepare('UPDATE `order` SET status = ? WHERE id = ?')->execute([$newStatus, $id]);

$referer = $_SERVER['HTTP_REFERER'] ?? '';
if (strpos($referer, '/admin/order/index.php') !== false || $referer === '/admin/order/') {
    header('Location: /admin/order/?ok=1');
} else {
    header('Location: /admin/order/detail.php?id=' . $id . '&ok=1');
}
exit;
