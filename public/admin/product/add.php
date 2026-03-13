<?php
/**
 * 商品管理：新增
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$pdo = Db::get();
$categories = $pdo->query('SELECT id, parent_id, name FROM category ORDER BY parent_id ASC, sort ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
$parentNames = [];
foreach ($pdo->query('SELECT id, name FROM category WHERE parent_id = 0')->fetchAll(PDO::FETCH_ASSOC) as $p) {
    $parentNames[(int)$p['id']] = $p['name'];
}
$categoryOptions = [];
foreach ($categories as $c) {
    $label = (int)$c['parent_id'] === 0 ? $c['name'] : ($parentNames[(int)$c['parent_id']] ?? '') . ' / ' . $c['name'];
    $categoryOptions[] = ['id' => (int)$c['id'], 'label' => $label];
}

$error = '';
$name = '';
$category_id = '0';
$price = '';
$image_url = '';
$stock = '0';
$status = '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = (string) ($_POST['category_id'] ?? '0');
    $price = trim($_POST['price'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $stock = (string) ($_POST['stock'] ?? '0');
    $status = isset($_POST['status']) ? '1' : '0';
    if ($name === '') {
        $error = '请填写商品名称';
    } elseif (!is_numeric($price) || (float)$price < 0) {
        $error = '请填写有效价格';
    } else {
        $stmt = $pdo->prepare('INSERT INTO product (category_id, name, price, image_url, stock, status) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([(int) $category_id, $name, (float) $price, $image_url ?: null, (int) $stock, (int) $status]);
        header('Location: /admin/product/?ok=1');
        exit;
    }
}

$pageTitle = '新增商品';
ob_start();
?>
<h2>新增商品</h2>
<?php if ($error): ?><p style="color:#dc2626;font-size:13px;margin-bottom:12px;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="" style="max-width:520px;">
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">商品名称 <span style="color:#dc2626;">*</span></label>
<input type="text" name="name" value="<?= htmlspecialchars($name) ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;" required>
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">分类</label>
<select name="category_id" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;">
<option value="0" <?= $category_id === '0' ? 'selected' : '' ?>>未分类</option>
<?php foreach ($categoryOptions as $opt): ?>
<option value="<?= $opt['id'] ?>" <?= $category_id === (string)$opt['id'] ? 'selected' : '' ?>><?= htmlspecialchars($opt['label']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">价格 <span style="color:#dc2626;">*</span></label>
<input type="text" name="price" value="<?= htmlspecialchars($price) ?>" placeholder="如 99.00" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;" required>
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">图片地址（选填）</label>
<input type="text" name="image_url" value="<?= htmlspecialchars($image_url) ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;">
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">库存</label>
<input type="number" name="stock" value="<?= htmlspecialchars($stock) ?>" min="0" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;">
</div>
<div style="margin-bottom:16px;">
<label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
<input type="checkbox" name="status" value="1" <?= $status === '1' ? 'checked' : '' ?>>
上架（前台展示）
</label>
</div>
<button type="submit" style="padding:10px 20px;background:#171717;color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;">保存</button>
<a href="/admin/product/" style="margin-left:12px;color:#737373;font-size:14px;">取消</a>
</form>
<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layout.php';
