<?php
/**
 * 分类管理：新增
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$pdo = Db::get();
$parents = $pdo->query('SELECT id, name FROM category WHERE parent_id = 0 ORDER BY sort ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$name = '';
$parent_id = '0';
$sort = '0';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $parent_id = (string) ($_POST['parent_id'] ?? '0');
    $sort = (string) ($_POST['sort'] ?? '0');
    if ($name === '') {
        $error = '请填写分类名称';
    } else {
        $stmt = $pdo->prepare('INSERT INTO category (parent_id, name, sort) VALUES (?, ?, ?)');
        $stmt->execute([(int) $parent_id, $name, (int) $sort]);
        header('Location: /admin/category/?ok=1');
        exit;
    }
}

$pageTitle = '新增分类';
ob_start();
?>
<h2>新增分类</h2>
<?php if ($error): ?><p style="color:#dc2626;font-size:13px;margin-bottom:12px;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="" style="max-width:400px;">
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">名称</label>
<input type="text" name="name" value="<?= htmlspecialchars($name) ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;" required>
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">父级分类</label>
<select name="parent_id" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;">
<option value="0" <?= $parent_id === '0' ? 'selected' : '' ?>>一级分类</option>
<?php foreach ($parents as $p): ?>
<option value="<?= (int)$p['id'] ?>" <?= $parent_id === (string)$p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">排序（数字越小越靠前）</label>
<input type="number" name="sort" value="<?= htmlspecialchars($sort) ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;">
</div>
<button type="submit" style="padding:10px 20px;background:#171717;color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;">保存</button>
<a href="/admin/category/" style="margin-left:12px;color:#737373;font-size:14px;">取消</a>
</form>
<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layout.php';
