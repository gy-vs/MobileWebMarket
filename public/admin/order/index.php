<?php
/**
 * 订单管理列表
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$pdo = Db::get();

// 分页配置
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

// 获取总数
$total = (int)$pdo->query('SELECT COUNT(*) FROM `order`')->fetchColumn();
$totalPages = (int)ceil($total / $perPage);

// 获取分页数据
$stmt = $pdo->prepare('
  SELECT o.id, o.user_id, o.total_amount, o.status, o.created_at,
         u.nickname AS user_nickname, u.username AS user_mobile
  FROM `order` o
  LEFT JOIN user u ON o.user_id = u.id
  ORDER BY o.id DESC
  LIMIT ? OFFSET ?
');
$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statusLabels = [
    'pending' => ['待付款', 'warning'],
    'paid' => ['已付款', 'success'],
    'shipped' => ['已发货', 'success'],
    'completed' => ['已完成', 'success'],
    'cancelled' => ['已取消', 'danger'],
];

$quickActions = [
    'pending' => ['status' => 'paid', 'label' => '确认付款', 'color' => 'success'],
    'paid' => ['status' => 'shipped', 'label' => '发货', 'color' => 'warning'],
    'shipped' => ['status' => 'completed', 'label' => '完成', 'color' => 'success'],
];

$msg = '';
if (isset($_GET['ok']) && $_GET['ok'] === '1') $msg = '<div class="alert alert-success">操作成功</div>';

$pageTitle = '订单管理';
ob_start();
?>
<div class="list-page">
    <?php if ($msg): ?>
    <div class="list-alert"><?= $msg ?></div>
    <?php endif; ?>
    <div class="content-card">
        <table class="table">
            <thead>
                <tr>
                    <th>订单号</th>
                    <th>用户</th>
                    <th>订单金额</th>
                    <th>状态</th>
                    <th>下单时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r):
                    $userDisplay = trim(($r['user_nickname'] ?? '') ?: ($r['user_mobile'] ?? '')) ?: '用户#' . (int)$r['user_id'];
                    $status = $statusLabels[$r['status']] ?? [$r['status'], 'secondary'];
                ?>
                <tr>
                    <td>#<?= (int)$r['id'] ?></td>
                    <td><?= htmlspecialchars($userDisplay) ?></td>
                    <td style="font-weight:600;">¥<?= number_format((float)$r['total_amount'], 2) ?></td>
                    <td><span class="badge badge-<?= $status[1] ?>"><?= $status[0] ?></span></td>
                    <td><?= htmlspecialchars($r['created_at']) ?></td>
                    <td>
                        <div class="actions">
                            <a href="/admin/order/detail.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-secondary">查看</a>
                            <?php if (isset($quickActions[$r['status']])): 
                                $qa = $quickActions[$r['status']];
                            ?>
                            <a href="/admin/order/update_status.php?id=<?= (int)$r['id'] ?>&status=<?= $qa['status'] ?>" 
                               class="btn btn-sm btn-<?= $qa['color'] ?>"
                               data-confirm="确定要将此订单状态更改为「<?= $qa['label'] ?>」吗？"
                               data-confirm-title="<?= $qa['label'] ?>"><?= $qa['label'] ?></a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($rows)): ?>
        <div class="empty-state">
            <p>暂无订单数据</p>
        </div>
        <?php endif; ?>
        
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="?page=1">首页</a>
            <a href="?page=<?= $page - 1 ?>">上一页</a>
            <?php else: ?>
            <span class="disabled">首页</span>
            <span class="disabled">上一页</span>
            <?php endif; ?>
            
            <?php
            $start = max(1, $page - 2);
            $end = min($totalPages, $page + 2);
            for ($i = $start; $i <= $end; $i++):
            ?>
            <?php if ($i === $page): ?>
            <span class="current"><?= $i ?></span>
            <?php else: ?>
            <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?= $page + 1 ?>">下一页</a>
            <a href="?page=<?= $totalPages ?>">末页</a>
            <?php else: ?>
            <span class="disabled">下一页</span>
            <span class="disabled">末页</span>
            <?php endif; ?>
            
            <span class="pagination-info">共 <?= $total ?> 条记录</span>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layout.php';
