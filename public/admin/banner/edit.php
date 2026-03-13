<?php
/**
 * 轮播图管理：编辑
 */
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Bootstrap.php';
AdminAuth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /admin/banner/');
    exit;
}

$pdo = Db::get();
$stmt = $pdo->prepare('SELECT id, title, image_url, link_url, sort, enabled FROM banner WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    header('Location: /admin/banner/');
    exit;
}

$error = '';
$title = $row['title'] ?? '';
$image_url = $row['image_url'];
$link_url = $row['link_url'] ?? '';
$sort = (string) $row['sort'];
$enabled = (string) $row['enabled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $link_url = trim($_POST['link_url'] ?? '');
    $sort = (string) ($_POST['sort'] ?? '0');
    $enabled = isset($_POST['enabled']) ? '1' : '0';
    if ($image_url === '') {
        $error = '请填写图片地址';
    } else {
        $stmt = $pdo->prepare('UPDATE banner SET title = ?, image_url = ?, link_url = ?, sort = ?, enabled = ? WHERE id = ?');
        $stmt->execute([$title ?: null, $image_url, $link_url ?: null, (int) $sort, (int) $enabled, $id]);
        header('Location: /admin/banner/?ok=1');
        exit;
    }
}

$pageTitle = '编辑轮播图';
ob_start();
?>
<h2>编辑轮播图</h2>
<?php if ($error): ?><p style="color:#dc2626;font-size:13px;margin-bottom:12px;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="" style="max-width:520px;">
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">标题（选填）</label>
<input type="text" name="title" value="<?= htmlspecialchars($title) ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;">
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">图片地址 <span style="color:#dc2626;">*</span></label>
<input type="text" name="image_url" value="<?= htmlspecialchars($image_url) ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;" required>
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">跳转链接（选填）</label>
<input type="text" name="link_url" value="<?= htmlspecialchars($link_url) ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;">
</div>
<div style="margin-bottom:16px;">
<label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">排序（数字越小越靠前）</label>
<input type="number" name="sort" value="<?= htmlspecialchars($sort) ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e5e5;border-radius:6px;font-size:14px;">
</div>
<div style="margin-bottom:16px;">
<label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
<input type="checkbox" name="enabled" value="1" <?= $enabled === '1' ? 'checked' : '' ?>>
启用（前台展示）
</label>
</div>
<button type="submit" style="padding:10px 20px;background:#171717;color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;">保存</button>
<a href="/admin/banner/" style="margin-left:12px;color:#737373;font-size:14px;">取消</a>
</form>
<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layout.php';
