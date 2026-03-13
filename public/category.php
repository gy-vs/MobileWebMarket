<?php
/**
 * 分类页 - VOYAGE 风格
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::init();

$pdo = Db::get();
$categoryId = (int) ($_GET['id'] ?? 0);

if ($categoryId === 0) {
    // 分类列表
    $categories = $pdo->query('SELECT id, parent_id, name FROM category WHERE parent_id = 0 ORDER BY sort ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
    $pageTitle = '分类';
    $currentTab = 'category';
    
    // 获取每个分类的商品数量（含该分类及其子分类下的商品）
    $countStmt = $pdo->prepare('SELECT COUNT(*) FROM product WHERE status = 1 AND category_id IN (SELECT id FROM category WHERE id = ? OR parent_id = ?)');
    
    ob_start();
    ?>
    <div class="section-header" style="margin-bottom:16px;">
        <h2 class="section-title">全部分类</h2>
    </div>
    
    <div class="category-grid">
    <?php 
    $icons = ['📱', '💻', '🎧', '⌚', '📷', '🎮', '🔌', '📦'];
    foreach ($categories as $i => $c): 
        $cid = (int)$c['id'];
        $countStmt->execute([$cid, $cid]);
        $count = (int)$countStmt->fetchColumn();
    ?>
        <a href="/category.php?id=<?= (int)$c['id'] ?>" class="category-item">
            <div class="icon"><?= $icons[$i % count($icons)] ?></div>
            <div>
                <div class="name"><?= htmlspecialchars($c['name']) ?></div>
                <div class="count"><?= $count ?> 件商品</div>
            </div>
        </a>
    <?php endforeach; ?>
    </div>
    
    <?php if (empty($categories)): ?>
    <div class="empty-tip">
        <div class="icon">
            <span class="iconify" data-icon="lucide:folder" data-width="40"></span>
        </div>
        <p>暂无分类</p>
        <a href="/" class="btn btn-primary">去首页看看</a>
    </div>
    <?php endif; ?>
    
    <?php
    $content = ob_get_clean();
} else {
    // 分类商品列表（含该分类及其子分类下的商品）
    $cat = $pdo->prepare('SELECT id, name FROM category WHERE id = ?');
    $cat->execute([$categoryId]);
    $cat = $cat->fetch(PDO::FETCH_ASSOC);
    if (!$cat) {
        header('Location: /category.php');
        exit;
    }
    
    $productsStmt = $pdo->prepare('SELECT id, name, price, image_url FROM product WHERE status = 1 AND category_id IN (SELECT id FROM category WHERE id = ? OR parent_id = ?) ORDER BY id DESC');
    $productsStmt->execute([$categoryId, $categoryId]);
    $products = $productsStmt->fetchAll(PDO::FETCH_ASSOC);
    
    $pageTitle = $cat['name'];
    $currentTab = 'category';
    
    ob_start();
    ?>
    <!-- 返回链接 -->
    <a href="/category.php" style="display:inline-flex; align-items:center; gap:6px; color:#64748b; font-size:13px; margin-bottom:16px;">
        <span class="iconify" data-icon="lucide:arrow-left" data-width="16"></span>
        全部分类
    </a>
    
    <div class="section-header" style="margin-bottom:16px;">
        <h2 class="section-title"><?= htmlspecialchars($cat['name']) ?></h2>
        <span style="font-size:12px; color:#64748b;"><?= count($products) ?> 件商品</span>
    </div>
    
    <?php if (!empty($products)): ?>
    <div class="product-grid">
    <?php foreach ($products as $p): ?>
        <a href="/product.php?id=<?= (int)$p['id'] ?>" class="product-card">
            <div class="img-wrap">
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
    <?php else: ?>
    <div class="empty-tip">
        <div class="icon">
            <span class="iconify" data-icon="lucide:package" data-width="40"></span>
        </div>
        <p>该分类下暂无商品</p>
        <a href="/" class="btn btn-primary">去首页看看</a>
    </div>
    <?php endif; ?>
    
    <?php
    $content = ob_get_clean();
}
include __DIR__ . '/layout_front.php';
