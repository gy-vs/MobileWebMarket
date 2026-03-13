<?php
/**
 * 商品详情 - VOYAGE 风格
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::init();

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /');
    exit;
}

$pdo = Db::get();
$stmt = $pdo->prepare('SELECT p.*, c.name as category_name FROM product p LEFT JOIN category c ON p.category_id = c.id WHERE p.id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product || (int)$product['status'] !== 1) {
    header('Location: /');
    exit;
}

$added = '';
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cart'])) {
    if (!UserAuth::isLoggedIn()) {
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['redirect' => '/login.php?redirect=' . urlencode('/product.php?id=' . $id)]);
            exit;
        }
        header('Location: /login.php?redirect=' . urlencode('/product.php?id=' . $id));
        exit;
    }
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    $userId = UserAuth::getUserId();
    $exists = $pdo->prepare('SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?');
    $exists->execute([$userId, $id]);
    $row = $exists->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $newQty = min((int)$row['quantity'] + $qty, (int)$product['stock']);
        $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ?')->execute([$newQty, $row['id']]);
    } else {
        $pdo->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)')->execute([$userId, $id, min($qty, (int)$product['stock'])]);
    }
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => true]);
        exit;
    }
    $added = '已加入购物车';
}

$pageTitle = $product['name'];
$currentTab = 'home';
$mainFadeClass = 'fade-in-opacity'; // 仅透明度淡入，避免 translateY 导致底部固定栏“降落”
ob_start();
?>
<style>
/* 为底部操作栏（在 tab 之上）留出空间，避免内容被遮挡 */
.product-detail { padding-bottom: 140px; }
/* 首屏即固定底栏，避免初次进入时按钮从内容区“跳动”到底部 */
.product-detail .actions {
    position: fixed;
    bottom: 64px;
    left: 0;
    right: 0;
}
</style>

<div class="product-detail">
    <!-- 商品图片 -->
    <div class="gallery">
        <?php if (!empty($product['image_url'])): ?>
        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="">
        <?php else: ?>
        <div style="width:100%;height:100%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;color:#94a3b8;">
            <span class="iconify" data-icon="lucide:image" data-width="48"></span>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- 商品信息 -->
    <div class="info">
        <!-- 价格 -->
        <div class="price-box">
            <span class="price"><span class="price-unit">¥</span><?= number_format((float)$product['price'], 2) ?></span>
        </div>
        
        <!-- 标题 -->
        <h1 class="title"><?= htmlspecialchars($product['name']) ?></h1>
        
        <!-- 标签 -->
        <div class="meta">
            <?php if (!empty($product['category_name'])): ?>
            <span style="display:inline-flex;align-items:center;gap:4px;">
                <span class="iconify" data-icon="lucide:tag" data-width="12"></span>
                <?= htmlspecialchars($product['category_name']) ?>
            </span>
            <?php endif; ?>
            <span style="display:inline-flex;align-items:center;gap:4px;">
                <span class="iconify" data-icon="lucide:package" data-width="12"></span>
                库存 <?= (int)$product['stock'] ?>
            </span>
        </div>
    </div>
    
    <!-- 服务保障 -->
    <div class="card" style="padding:16px; margin:12px 0;">
        <div style="font-size:13px; font-weight:500; color:#0f172a; margin-bottom:12px;">服务保障</div>
        <div style="display:flex; gap:16px; flex-wrap:wrap; font-size:12px; color:#64748b;">
            <span style="display:flex;align-items:center;gap:4px;">
                <span class="iconify text-emerald-500" data-icon="lucide:check-circle" data-width="14"></span>
                正品保证
            </span>
            <span style="display:flex;align-items:center;gap:4px;">
                <span class="iconify text-emerald-500" data-icon="lucide:check-circle" data-width="14"></span>
                7天退换
            </span>
            <span style="display:flex;align-items:center;gap:4px;">
                <span class="iconify text-emerald-500" data-icon="lucide:check-circle" data-width="14"></span>
                极速发货
            </span>
        </div>
    </div>
    
    <div id="add-cart-msg" style="margin-bottom:12px;"><?php if ($added): ?>
    <div style="padding:12px 16px; background:#dcfce7; border-radius:8px; color:#166534; font-size:13px; display:flex; align-items:center; gap:8px;">
        <span class="iconify" data-icon="lucide:check-circle" data-width="18"></span>
        <?= htmlspecialchars($added) ?>
        <a href="/cart.php" style="margin-left:auto; color:#166534; text-decoration:underline;">查看购物车</a>
    </div>
    <?php endif; ?></div>
    
    <!-- 底部操作栏：仅加入购物车，全宽（内联定位避免首屏“降落”闪烁） -->
    <div class="actions" style="position:fixed;bottom:64px;left:0;right:0;z-index:110;">
        <form id="add-cart-form" method="post" style="width:100%; display:flex;">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" name="add_cart" value="1" class="btn btn-primary btn-add-cart" style="flex:1; gap:8px;">
                <span class="iconify" data-icon="lucide:plus" data-width="18"></span>
                加入购物车
            </button>
        </form>
    </div>
</div>
<script>
(function(){
    function init() {
        var form = document.getElementById('add-cart-form');
        var msgEl = document.getElementById('add-cart-msg');
        if (!form || !msgEl) return;
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var btn = form.querySelector('.btn-add-cart');
            if (btn && btn.disabled) return;
            if (btn) btn.disabled = true;
            var fd = new FormData(form);
            fd.append('add_cart', '1');
            var xhr = new XMLHttpRequest();
            var url = '/product.php?id=<?= (int)$id ?>';
            xhr.open('POST', url);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.onload = function() {
                if (btn) btn.disabled = false;
                try {
                    var j = JSON.parse(xhr.responseText);
                    if (j.redirect) { window.location.href = j.redirect; return; }
                    if (j.ok) {
                        msgEl.innerHTML = '<div style="padding:12px 16px; background:#dcfce7; border-radius:8px; color:#166534; font-size:13px; display:flex; align-items:center; gap:8px;"><span class="iconify" data-icon="lucide:check-circle" data-width="18"></span>已加入购物车<a href="/cart.php" style="margin-left:auto; color:#166534; text-decoration:underline;">查看购物车</a></div>';
                        if (window.Iconify && window.Iconify.scan) window.Iconify.scan(msgEl);
                    }
                } catch (err) {
                    form.submit();
                }
            };
            xhr.onerror = function() { if (btn) btn.disabled = false; form.submit(); };
            xhr.send(fd);
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout_front.php';
