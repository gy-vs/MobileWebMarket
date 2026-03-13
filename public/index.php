<?php
/**
 * 前台首页 - VOYAGE 风格 + 京东式布局
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';

UserAuth::init();

$pdo = Db::get();
$banners = $pdo->query('SELECT id, title, image_url, link_url FROM banner WHERE enabled = 1 ORDER BY sort ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query('SELECT id, name FROM category ORDER BY sort ASC, id ASC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$stmt = $pdo->prepare('SELECT id, name, price, image_url FROM product WHERE status = 1 ORDER BY id DESC LIMIT ? OFFSET ?');
$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = (int) $pdo->query('SELECT COUNT(*) FROM product WHERE status = 1')->fetchColumn();
$totalPages = (int) ceil($total / $perPage);

$pageTitle = '首页';
$currentTab = 'home';
ob_start();
?>
<!-- 轮播图 -->
<div class="banner-wrap">
<?php if (!empty($banners)): ?>
    <div id="banner" style="position:relative; aspect-ratio:2.5/1; background:#e2e8f0;">
    <?php foreach ($banners as $i => $b): ?>
        <a href="<?= htmlspecialchars($b['link_url'] ?? '#') ?>" class="banner-item" data-index="<?= $i ?>" style="display:<?= $i === 0 ? 'block' : 'none' ?>; position:absolute; inset:0;">
            <img src="<?= htmlspecialchars($b['image_url']) ?>" alt="<?= htmlspecialchars($b['title'] ?? '') ?>" style="width:100%;height:100%;object-fit:cover;">
        </a>
    <?php endforeach; ?>
    </div>
    <?php if (count($banners) > 1): ?>
    <div class="banner-indicators">
        <?php for ($i = 0; $i < count($banners); $i++): ?>
        <span class="<?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>"></span>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
<?php else: ?>
    <div style="aspect-ratio:2.5/1; background:linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%); display:flex; align-items:center; justify-content:center; color:#94a3b8;">
        <span class="iconify" data-icon="lucide:image" data-width="48"></span>
    </div>
<?php endif; ?>
</div>

<!-- 快捷入口 (京东风格) -->
<div class="quick-nav">
    <?php 
    $icons = ['📱', '💻', '🎧', '⌚', '📷'];
    foreach ($categories as $i => $cat): 
    ?>
    <a href="/category.php?id=<?= (int)$cat['id'] ?>">
        <div class="icon"><?= $icons[$i % count($icons)] ?></div>
        <span><?= htmlspecialchars($cat['name']) ?></span>
    </a>
    <?php endforeach; ?>
    <?php if (count($categories) < 5): ?>
    <a href="/category.php">
        <div class="icon">📦</div>
        <span>全部分类</span>
    </a>
    <?php endif; ?>
</div>

<!-- 特色横幅 -->
<div class="features-bar">
    <div class="item">
        <div class="icon">
            <span class="iconify" data-icon="lucide:shield-check" data-width="18"></span>
        </div>
        <span class="text">正品保障</span>
    </div>
    <div class="item">
        <div class="icon">
            <span class="iconify" data-icon="lucide:truck" data-width="18"></span>
        </div>
        <span class="text">极速发货</span>
    </div>
    <div class="item">
        <div class="icon">
            <span class="iconify" data-icon="lucide:headphones" data-width="18"></span>
        </div>
        <span class="text">售后无忧</span>
    </div>
</div>

<!-- 商品推荐 -->
<div class="section-header">
    <h2 class="section-title">精选好物</h2>
    <a href="/category.php" class="section-more">
        查看全部
        <span class="iconify" data-icon="lucide:chevron-right" data-width="14"></span>
    </a>
</div>

<div class="product-grid">
<?php foreach ($products as $i => $p): ?>
    <a href="/product.php?id=<?= (int)$p['id'] ?>" class="product-card">
        <div class="img-wrap">
            <?php if ($i < 2): ?><span class="tag">热卖</span><?php endif; ?>
            <?php if (!empty($p['image_url'])): ?>
            <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="" loading="lazy" onerror="this.style.display='none'">
            <?php endif; ?>
        </div>
        <div class="info">
            <div class="name"><?= htmlspecialchars($p['name']) ?></div>
            <div class="price-row">
                <span class="price"><span class="price-unit">¥</span><?= number_format((float)$p['price'], 2) ?></span>
            </div>
        </div>
    </a>
<?php endforeach; ?>
</div>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>">
        <span class="iconify" data-icon="lucide:chevron-left" data-width="16"></span>
    </a>
    <?php endif; ?>
    <span class="current"><?= $page ?></span>
    <span style="color:#94a3b8;">/ <?= $totalPages ?></span>
    <?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>">
        <span class="iconify" data-icon="lucide:chevron-right" data-width="16"></span>
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if (count($banners) > 1): ?>
<script>
(function(){
    var items = document.querySelectorAll('.banner-item');
    var dots = document.querySelectorAll('.banner-indicators span');
    var n = items.length, i = 0;
    function show(j){ 
        items.forEach(function(el,k){ el.style.display = k===j ? 'block' : 'none'; }); 
        dots.forEach(function(el,k){ 
            if(k===j) el.classList.add('active'); 
            else el.classList.remove('active'); 
        }); 
        i = j; 
    }
    setInterval(function(){ show((i+1) % n); }, 4000);
})();
</script>
<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout_front.php';
