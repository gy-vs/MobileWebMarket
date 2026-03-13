<?php
/**
 * 分类管理列表 - 树形结构展示
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$pdo = Db::get();

// 获取所有分类
$allCategories = $pdo->query('SELECT id, parent_id, name, sort, created_at FROM category ORDER BY sort ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);

// 构建树形结构：先获取一级分类，再将子分类挂到父分类下
$parentCategories = [];
$childrenMap = [];

foreach ($allCategories as $cat) {
    if ((int)$cat['parent_id'] === 0) {
        $parentCategories[] = $cat;
    } else {
        $parentId = (int)$cat['parent_id'];
        if (!isset($childrenMap[$parentId])) {
            $childrenMap[$parentId] = [];
        }
        $childrenMap[$parentId][] = $cat;
    }
}

// 构建最终的展示列表（父分类后面紧跟其子分类）
$rows = [];
foreach ($parentCategories as $parent) {
    $rows[] = $parent;
    $parentId = (int)$parent['id'];
    if (isset($childrenMap[$parentId])) {
        foreach ($childrenMap[$parentId] as $child) {
            $rows[] = $child;
        }
    }
}

// 分页配置
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$total = count($rows);
$totalPages = (int)ceil($total / $perPage);
$offset = ($page - 1) * $perPage;
$rows = array_slice($rows, $offset, $perPage);

// 构建父分类名称映射
$parentNames = [];
foreach ($parentCategories as $p) {
    $parentNames[(int)$p['id']] = $p['name'];
}

$msg = '';
if (isset($_GET['ok']) && $_GET['ok'] === '1') $msg = '<div class="alert alert-success">操作成功</div>';
if (isset($_GET['err'])) {
    if ($_GET['err'] === 'children') $msg = '<div class="alert alert-error">该分类下有子分类，无法删除</div>';
    elseif ($_GET['err'] === 'products') $msg = '<div class="alert alert-error">该分类下有关联商品，无法删除</div>';
}

$pageTitle = '分类管理';
ob_start();
?>
<div class="list-page">
    <?php if ($msg): ?>
    <div class="list-alert"><?= $msg ?></div>
    <?php endif; ?>
    <div class="toolbar">
        <a href="/admin/category/add.php" class="btn btn-primary">
            <span class="iconify" data-icon="lucide:plus" data-width="16"></span>
            新增分类
        </a>
    </div>
    
    <div class="content-card">
        <table class="table">
            <thead>
                <tr>
                    <th>名称</th>
                    <th>类型</th>
                    <th>排序</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r):
                    $isChild = (int)$r['parent_id'] !== 0;
                    $parentName = $isChild ? ($parentNames[(int)$r['parent_id']] ?? '-') : '';
                ?>
                <tr>
                    <td>
                        <?php if ($isChild): ?>
                        <span style="display:inline-flex; align-items:center; padding-left:24px; color:#64748b;">
                            <span class="iconify" data-icon="lucide:corner-down-right" data-width="14" style="margin-right:8px; opacity:0.5;"></span>
                            <?= htmlspecialchars($r['name']) ?>
                        </span>
                        <?php else: ?>
                        <span style="font-weight:600; color:#0f172a;">
                            <span class="iconify" data-icon="lucide:folder" data-width="14" style="margin-right:6px; color:#10b981;"></span>
                            <?= htmlspecialchars($r['name']) ?>
                        </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($isChild): ?>
                        <span style="font-size:12px; color:#64748b;">子分类 · <?= htmlspecialchars($parentName) ?></span>
                        <?php else: ?>
                        <span class="badge badge-success">一级分类</span>
                        <?php endif; ?>
                    </td>
                    <td><?= (int)$r['sort'] ?></td>
                    <td>
                        <div class="actions">
                            <a href="/admin/category/edit.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-secondary">编辑</a>
                            <a href="/admin/category/delete.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" data-confirm="确定要删除该分类吗？删除后无法恢复。" data-confirm-title="删除分类">删除</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($rows)): ?>
        <div class="empty-state">
            <p>暂无分类数据</p>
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
