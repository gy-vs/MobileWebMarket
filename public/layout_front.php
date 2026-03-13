<?php
/**
 * 前台统一布局 - VOYAGE 风格 (移动端优先)
 * 使用前定义 $pageTitle、$content、$currentTab（home|cart|category|user）
 */
header('Content-Type: text/html; charset=utf-8');
if (!isset($pageTitle) || !isset($content) || !isset($currentTab)) {
    throw new RuntimeException('layout_front 需要 $pageTitle、$content、$currentTab');
}
$tabs = [
    'home' => ['url' => '/', 'label' => '首页', 'icon' => 'lucide:home'],
    'category' => ['url' => '/category.php', 'label' => '分类', 'icon' => 'lucide:grid-3x3'],
    'cart' => ['url' => '/cart.php', 'label' => '购物车', 'icon' => 'lucide:shopping-cart'],
    'user' => ['url' => '/user.php', 'label' => '我的', 'icon' => 'lucide:user'],
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title><?= htmlspecialchars($pageTitle) ?> - 手机商城</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconify -->
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/front.css">
</head>
<body class="selection:bg-emerald-600 selection:text-white">
    <!-- 顶栏 -->
    <header class="topbar">
        <div class="logo">
            <div class="logo-icon">
                <span class="iconify" data-icon="lucide:shopping-bag" data-width="16"></span>
            </div>
            <span class="title"><?= htmlspecialchars($pageTitle) ?></span>
        </div>
    </header>
    
    <!-- 主内容 -->
    <main class="container <?= isset($mainFadeClass) ? htmlspecialchars($mainFadeClass) : 'fade-in' ?>">
        <?= $content ?>
    </main>
    
    <!-- 底部导航 -->
    <nav class="bottom-nav">
        <?php foreach ($tabs as $key => $item): ?>
        <a href="<?= htmlspecialchars($item['url']) ?>" class="<?= $currentTab === $key ? 'active' : '' ?>">
            <span class="icon">
                <span class="iconify" data-icon="<?= $item['icon'] ?>" data-width="24"></span>
            </span>
            <span><?= htmlspecialchars($item['label']) ?></span>
        </a>
        <?php endforeach; ?>
    </nav>
</body>
</html>
