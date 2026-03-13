<?php
/**
 * 商品管理列表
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
$total = (int)$pdo->query('SELECT COUNT(*) FROM product')->fetchColumn();
$totalPages = (int)ceil($total / $perPage);

// 获取分页数据
$stmt = $pdo->prepare('SELECT p.id, p.category_id, p.name, p.price, p.image_url, p.stock, p.status, p.created_at, c.name AS category_name FROM product p LEFT JOIN category c ON p.category_id = c.id ORDER BY p.id DESC LIMIT ? OFFSET ?');
$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$msg = '';
if (isset($_GET['ok']) && $_GET['ok'] === '1') $msg = '<div class="alert alert-success">操作成功</div>';

$pageTitle = '商品管理';
ob_start();
?>
<div class="list-page">
    <?php if ($msg): ?>
    <div class="list-alert"><?= $msg ?></div>
    <?php endif; ?>
    <div class="toolbar">
        <a href="/admin/product/add.php" class="btn btn-primary">
            <span class="iconify" data-icon="lucide:plus" data-width="16"></span>
            新增商品
        </a>
    </div>
    
    <div class="content-card">
        <table class="table">
            <thead>
                <tr>
                    <th>预览</th>
                    <th>名称</th>
                    <th>分类</th>
                    <th>价格</th>
                    <th>库存</th>
                    <th>状态</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td>
                        <?php if (!empty($r['image_url'])): ?>
                        <img src="<?= htmlspecialchars($r['image_url']) ?>" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:4px;" onerror="this.style.display='none'">
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td><?= htmlspecialchars($r['category_name'] ?? '—') ?></td>
                    <td style="font-weight:600;">¥<?= number_format((float)$r['price'], 2) ?></td>
                    <td><?= (int)$r['stock'] ?></td>
                    <td>
                        <?php if ((int)$r['status']): ?>
                        <span class="badge badge-success">上架</span>
                        <?php else: ?>
                        <span class="badge badge-warning">下架</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="/admin/product/toggle.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-warning"><?= (int)$r['status'] ? '下架' : '上架' ?></a>
                            <a href="/admin/product/edit.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-secondary">编辑</a>
                            <a href="/admin/product/delete.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" data-confirm="确定要删除该商品吗？删除后无法恢复。" data-confirm-title="删除商品">删除</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($rows)): ?>
        <div class="empty-state">
            <p>暂无商品数据</p>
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
