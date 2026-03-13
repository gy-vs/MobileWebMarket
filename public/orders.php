<?php
/**
 * 我的订单列表（客户中心内入口）
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::init();
UserAuth::requireLogin();

$userId = UserAuth::getUserId();
$pdo = Db::get();
$rows = $pdo->prepare('SELECT id, total_amount, status, created_at FROM `order` WHERE user_id = ? ORDER BY id DESC');
$rows->execute([$userId]);
$rows = $rows->fetchAll(PDO::FETCH_ASSOC);

$statusLabels = ['pending' => '待付款', 'paid' => '已付款', 'shipped' => '已发货', 'completed' => '已完成', 'cancelled' => '已取消'];

$pageTitle = '我的订单';
$currentTab = 'user';
$ok = isset($_GET['ok']);
ob_start();
?>
<?php if ($ok): ?><p style="color:#16a34a; margin-bottom:12px;">下单成功。</p><?php endif; ?>
<?php if (empty($rows)): ?>
<div class="empty-tip">
    <div class="icon">
        <span class="iconify" data-icon="lucide:clipboard-list" data-width="40"></span>
    </div>
    <p>暂无订单</p>
    <a href="/" class="btn btn-primary">去逛逛</a>
</div>
<?php else: ?>
<?php foreach ($rows as $r): ?>
<a href="/order_detail.php?id=<?= (int)$r['id'] ?>" class="card" style="display:flex; align-items:center; justify-content:space-between; padding:16px; margin-bottom:12px; text-decoration:none; color:inherit;">
    <div>
        <p style="margin:0 0 8px;">订单 #<?= (int)$r['id'] ?> · <?= htmlspecialchars($statusLabels[$r['status']] ?? $r['status']) ?></p>
        <p style="margin:0 0 8px;">¥<?= number_format((float)$r['total_amount'], 2) ?> · <?= htmlspecialchars($r['created_at']) ?></p>
    </div>
    <span class="iconify" data-icon="lucide:chevron-right" data-width="20" style="color:var(--text-muted); flex-shrink:0;"></span>
</a>
<?php endforeach; ?>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout_front.php';
