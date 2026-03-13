<?php
/**
 * 订单详情 - 前端（VOYAGE 风格）
 * 仅可查看本人订单
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::init();
UserAuth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /orders.php');
    exit;
}

$userId = UserAuth::getUserId();
$pdo = Db::get();
$stmt = $pdo->prepare('SELECT id, user_id, total_amount, status, created_at FROM `order` WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $userId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    header('Location: /orders.php');
    exit;
}

$items = $pdo->prepare('
  SELECT oi.product_id, oi.quantity, oi.price,
         p.name AS product_name, p.image_url
  FROM order_item oi
  LEFT JOIN product p ON oi.product_id = p.id
  WHERE oi.order_id = ?
  ORDER BY oi.id
');
$items->execute([$id]);
$items = $items->fetchAll(PDO::FETCH_ASSOC);

$statusLabels = ['pending' => '待付款', 'paid' => '已付款', 'shipped' => '已发货', 'completed' => '已完成', 'cancelled' => '已取消'];
$statusText = $statusLabels[$order['status']] ?? $order['status'];

$pageTitle = '订单详情';
$currentTab = 'user';
ob_start();
?>
<!-- 返回链接 -->
<a href="/orders.php" style="display:inline-flex; align-items:center; gap:6px; color:var(--text-secondary); font-size:13px; margin-bottom:16px; text-decoration:none;">
    <span class="iconify" data-icon="lucide:arrow-left" data-width="16"></span>
    返回订单列表
</a>

<!-- 订单状态与概要 -->
<div class="card" style="padding:16px; margin-bottom:16px;">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
        <div>
            <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">订单编号</div>
            <div style="font-size:16px; font-weight:600; color:var(--text-primary);">#<?= (int)$order['id'] ?></div>
        </div>
        <span style="font-size:13px; font-weight:500; color:var(--accent-color);"><?= htmlspecialchars($statusText) ?></span>
    </div>
    <div style="margin-top:16px; padding-top:12px; border-top:1px solid var(--border-light); display:flex; justify-content:space-between; font-size:13px; color:var(--text-secondary);">
        <span>下单时间 <?= htmlspecialchars($order['created_at']) ?></span>
    </div>
</div>

<!-- 商品明细 -->
<div class="card" style="padding:0; margin-bottom:16px; overflow:hidden;">
    <div class="card-header" style="font-size:14px;">商品明细</div>
    <div style="border-top:1px solid var(--border-light);">
        <?php foreach ($items as $item):
            $name = $item['product_name'] ?? ('商品#' . (int)$item['product_id']);
            $subtotal = (float)$item['price'] * (int)$item['quantity'];
        ?>
        <div class="cart-item" style="margin:0;">
            <div class="thumb">
                <?php if (!empty($item['image_url'])): ?>
                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="" loading="lazy" onerror="this.style.display='none'">
                <?php else: ?>
                <div style="width:100%; height:100%; background:var(--bg-color); display:flex; align-items:center; justify-content:center;">
                    <span class="iconify" data-icon="lucide:image" data-width="24" style="color:var(--text-muted);"></span>
                </div>
                <?php endif; ?>
            </div>
            <div class="detail" style="min-width:0;">
                <div class="name"><?= htmlspecialchars($name) ?></div>
                <div class="bottom" style="margin-top:8px;">
                    <span style="font-size:12px; color:var(--text-muted);">¥<?= number_format((float)$item['price'], 2) ?> × <?= (int)$item['quantity'] ?></span>
                    <span class="price" style="font-size:15px;">¥<?= number_format($subtotal, 2) ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- 订单金额 -->
<div class="card" style="padding:16px;">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <span style="font-size:14px; color:var(--text-secondary);">订单金额</span>
        <span style="font-size:20px; font-weight:600; color:var(--price-color);"><span style="font-size:12px;">¥</span><?= number_format((float)$order['total_amount'], 2) ?></span>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout_front.php';
