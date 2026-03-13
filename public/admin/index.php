<?php
/**
 * 后台仪表盘
 */
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Bootstrap.php';

AdminAuth::requireLogin();

$pdo = Db::get();

// 获取统计数据
$productCount = (int) $pdo->query('SELECT COUNT(*) FROM product WHERE status = 1')->fetchColumn();
$categoryCount = (int) $pdo->query('SELECT COUNT(*) FROM category')->fetchColumn();
$orderCount = (int) $pdo->query('SELECT COUNT(*) FROM `order`')->fetchColumn();
$userCount = (int) $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn();

// 获取最近订单
$recentOrders = $pdo->query('SELECT o.id, o.total_amount, o.status, o.created_at, COALESCE(u.nickname, u.username) AS mobile FROM `order` o LEFT JOIN user u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = '仪表盘';
ob_start();
?>
<div>
    <!-- 统计卡片 -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="label">
                <span class="iconify" data-icon="lucide:package" data-width="14" style="margin-right:4px;"></span>
                商品总数
            </div>
            <div class="value"><?= number_format($productCount) ?></div>
            <div class="trend up">
                <span class="iconify" data-icon="lucide:trending-up" data-width="12"></span>
                在售商品
            </div>
        </div>
        
        <div class="stat-card">
            <div class="label">
                <span class="iconify" data-icon="lucide:folder-tree" data-width="14" style="margin-right:4px;"></span>
                商品分类
            </div>
            <div class="value"><?= number_format($categoryCount) ?></div>
            <div class="trend up">
                <span class="iconify" data-icon="lucide:check" data-width="12"></span>
                分类数量
            </div>
        </div>
        
        <div class="stat-card">
            <div class="label">
                <span class="iconify" data-icon="lucide:clipboard-list" data-width="14" style="margin-right:4px;"></span>
                订单总数
            </div>
            <div class="value"><?= number_format($orderCount) ?></div>
            <div class="trend up">
                <span class="iconify" data-icon="lucide:shopping-cart" data-width="12"></span>
                累计订单
            </div>
        </div>
        
        <div class="stat-card">
            <div class="label">
                <span class="iconify" data-icon="lucide:users" data-width="14" style="margin-right:4px;"></span>
                注册用户
            </div>
            <div class="value"><?= number_format($userCount) ?></div>
            <div class="trend up">
                <span class="iconify" data-icon="lucide:user-plus" data-width="12"></span>
                用户数量
            </div>
        </div>
    </div>

    <!-- 最近订单 -->
    <div class="content-card">
        <h2>最近订单</h2>
        
        <?php if (empty($recentOrders)): ?>
        <div class="empty-state">
            <div class="icon">
                <span class="iconify" data-icon="lucide:inbox" data-width="48"></span>
            </div>
            <p>暂无订单数据</p>
        </div>
        <?php else: ?>
        <table class="table" style="margin: 0 -24px; width: calc(100% + 48px);">
            <thead>
                <tr>
                    <th>订单号</th>
                    <th>用户</th>
                    <th>金额</th>
                    <th>状态</th>
                    <th>时间</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td>#<?= (int)$order['id'] ?></td>
                    <td><?= htmlspecialchars($order['mobile'] ?? '未知') ?></td>
                    <td style="font-weight:600;">¥<?= number_format((float)$order['total_amount'], 2) ?></td>
                    <td>
                        <?php
                        $statusMap = [
                            'pending' => ['待付款', 'warning'],
                            'paid' => ['已付款', 'success'],
                            'shipped' => ['已发货', 'success'],
                            'completed' => ['已完成', 'success'],
                            'cancelled' => ['已取消', 'danger'],
                        ];
                        $s = $statusMap[$order['status']] ?? ['未知', 'secondary'];
                        ?>
                        <span class="badge badge-<?= $s[1] ?>"><?= $s[0] ?></span>
                    </td>
                    <td style="color:#64748b; font-size:12px;"><?= htmlspecialchars($order['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="padding:16px 0 0; text-align:right; margin: 12px -24px 0; padding-right: 24px; border-top: 1px solid #f1f5f9;">
            <a href="/admin/order/" class="btn btn-outline btn-sm">
                查看全部订单
                <span class="iconify" data-icon="lucide:arrow-right" data-width="14"></span>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
