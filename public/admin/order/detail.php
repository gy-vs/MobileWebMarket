<?php
/**
 * 订单明细页面
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /admin/order/');
    exit;
}

$pdo = Db::get();
$stmt = $pdo->prepare('
  SELECT o.id, o.user_id, o.total_amount, o.status, o.created_at,
         u.nickname AS user_nickname, u.username AS user_mobile
  FROM `order` o
  LEFT JOIN user u ON o.user_id = u.id
  WHERE o.id = ?
');
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    header('Location: /admin/order/');
    exit;
}

$items = $pdo->prepare('
  SELECT oi.id, oi.product_id, oi.quantity, oi.price,
         p.name AS product_name, p.image_url
  FROM order_item oi
  LEFT JOIN product p ON oi.product_id = p.id
  WHERE oi.order_id = ?
  ORDER BY oi.id
');
$items->execute([$id]);
$items = $items->fetchAll(PDO::FETCH_ASSOC);

$statusLabels = [
    'pending' => ['待付款', 'warning'],
    'paid' => ['已付款', 'success'],
    'shipped' => ['已发货', 'success'],
    'completed' => ['已完成', 'success'],
    'cancelled' => ['已取消', 'danger'],
];
$status = $statusLabels[$order['status']] ?? [$order['status'], 'secondary'];
$userDisplay = trim(($order['user_nickname'] ?? '') ?: ($order['user_mobile'] ?? '')) ?: '用户#' . (int)$order['user_id'];

$allowedActions = [
    'pending' => [
        ['status' => 'paid', 'label' => '确认付款', 'icon' => 'lucide:credit-card', 'color' => 'success'],
        ['status' => 'cancelled', 'label' => '取消订单', 'icon' => 'lucide:x-circle', 'color' => 'danger'],
    ],
    'paid' => [
        ['status' => 'shipped', 'label' => '确认发货', 'icon' => 'lucide:truck', 'color' => 'primary'],
        ['status' => 'cancelled', 'label' => '取消订单', 'icon' => 'lucide:x-circle', 'color' => 'danger'],
    ],
    'shipped' => [
        ['status' => 'completed', 'label' => '确认完成', 'icon' => 'lucide:check-circle', 'color' => 'success'],
    ],
    'completed' => [],
    'cancelled' => [],
];
$actions = $allowedActions[$order['status']] ?? [];

$msg = '';
if (isset($_GET['ok']) && $_GET['ok'] === '1') $msg = '<div class="alert alert-success">操作成功</div>';
if (isset($_GET['err'])) {
    if ($_GET['err'] === 'invalid_status') $msg = '<div class="alert alert-error">无效的状态</div>';
    elseif ($_GET['err'] === 'invalid_transition') $msg = '<div class="alert alert-error">当前状态不允许此操作</div>';
}

$pageTitle = '订单详情';
ob_start();
?>
<?php if ($msg): ?>
<div style="margin-bottom:16px;"><?= $msg ?></div>
<?php endif; ?>

<div class="content-card">
    <!-- 订单信息 -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:24px; padding:24px; border-bottom:1px solid #e5e5e5;">
        <div>
            <div style="font-size:12px; color:#666; margin-bottom:4px;">订单编号</div>
            <div style="font-size:18px; font-weight:600; color:#000;">#<?= (int)$order['id'] ?></div>
        </div>
        <div>
            <div style="font-size:12px; color:#666; margin-bottom:4px;">下单用户</div>
            <div style="font-size:14px; color:#000;"><?= htmlspecialchars($userDisplay) ?></div>
        </div>
        <div>
            <div style="font-size:12px; color:#666; margin-bottom:4px;">订单状态</div>
            <div><span class="badge badge-<?= $status[1] ?>"><?= $status[0] ?></span></div>
        </div>
        <div>
            <div style="font-size:12px; color:#666; margin-bottom:4px;">下单时间</div>
            <div style="font-size:14px; color:#000;"><?= htmlspecialchars($order['created_at']) ?></div>
        </div>
        <div>
            <div style="font-size:12px; color:#666; margin-bottom:4px;">订单金额</div>
            <div style="font-size:20px; font-weight:600; color:#dc2626;">¥<?= number_format((float)$order['total_amount'], 2) ?></div>
        </div>
    </div>
    
    <!-- 商品明细 -->
    <table class="table">
        <thead>
            <tr>
                <th>商品</th>
                <th>单价</th>
                <th>数量</th>
                <th>小计</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item):
                $name = $item['product_name'] ?? ('商品#' . (int)$item['product_id']);
                $subtotal = (float)$item['price'] * (int)$item['quantity'];
            ?>
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <?php if (!empty($item['image_url'])): ?>
                        <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="" style="width:48px; height:48px; object-fit:cover; border-radius:4px;">
                        <?php endif; ?>
                        <span><?= htmlspecialchars($name) ?></span>
                    </div>
                </td>
                <td>¥<?= number_format((float)$item['price'], 2) ?></td>
                <td><?= (int)$item['quantity'] ?></td>
                <td style="font-weight:600;">¥<?= number_format($subtotal, 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if (!empty($actions)): ?>
    <!-- 操作区域 -->
    <div style="padding:24px; border-top:1px solid #e5e7eb; display:flex; gap:12px; flex-wrap:wrap; justify-content:flex-end;">
        <a href="/admin/order/" class="btn btn-outline" style="background:#fff; border:1px solid #e2e8f0; color:#64748b; padding:10px 20px;">
            <span class="iconify" data-icon="lucide:arrow-left" data-width="16"></span>
            返回列表
        </a>
        <?php foreach ($actions as $action): ?>
        <?php 
            $btnClass = 'btn';
            $btnStyle = '';
            if ($action['color'] === 'success') {
                $btnStyle = 'background:#10b981; color:#fff;';
            } elseif ($action['color'] === 'primary') {
                $btnStyle = 'background:#0f172a; color:#fff;';
            } elseif ($action['color'] === 'danger') {
                $btnStyle = 'background:#fff; border:1px solid #fecaca; color:#ef4444;';
            }
        ?>
        <a href="/admin/order/update_status.php?id=<?= (int)$order['id'] ?>&status=<?= $action['status'] ?>" 
           class="<?= $btnClass ?>" 
           style="<?= $btnStyle ?> padding:10px 20px;"
           data-confirm="<?= $action['status'] === 'cancelled' ? '确定要取消此订单吗？取消后无法恢复。' : '确定要将订单状态更改为「' . $action['label'] . '」吗？' ?>"
           data-confirm-title="<?= $action['label'] ?>">
            <span class="iconify" data-icon="<?= $action['icon'] ?>" data-width="16"></span>
            <?= $action['label'] ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <!-- 返回按钮 -->
    <div style="padding:24px; border-top:1px solid #e5e7eb; display:flex; justify-content:flex-end;">
        <a href="/admin/order/" class="btn btn-outline" style="background:#fff; border:1px solid #e2e8f0; color:#64748b; padding:10px 20px;">
            <span class="iconify" data-icon="lucide:arrow-left" data-width="16"></span>
            返回列表
        </a>
    </div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layout.php';
