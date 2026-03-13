<?php
/**
 * 客户中心 - VOYAGE 风格
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::init();

$pageTitle = '我的';
$currentTab = 'user';

if (!UserAuth::isLoggedIn()) {
    ob_start();
    ?>
    <div class="user-header" style="margin:-12px -16px 16px; padding:40px 20px;">
        <div class="avatar">
            <span class="iconify" data-icon="lucide:user" data-width="32"></span>
        </div>
        <div class="name">您好，请登录</div>
    </div>
    
    <div style="padding:0 16px; display:flex; gap:12px;">
        <a href="/login.php" class="btn btn-primary btn-block">
            <span class="iconify" data-icon="lucide:log-in" data-width="18"></span>
            登录
        </a>
        <a href="/register.php" class="btn btn-outline btn-block">
            <span class="iconify" data-icon="lucide:user-plus" data-width="18"></span>
            注册
        </a>
    </div>
    <?php
    $content = ob_get_clean();
    include __DIR__ . '/layout_front.php';
    exit;
}

$user = UserAuth::getUser();

ob_start();
?>
<!-- 用户头部 -->
<div class="user-header">
    <div class="avatar">
        <span class="iconify" data-icon="lucide:user" data-width="32"></span>
    </div>
    <div class="name"><?= htmlspecialchars($user['nickname'] ?: $user['username']) ?></div>
    <div class="mobile">@<?= htmlspecialchars($user['username']) ?></div>
</div>

<!-- 功能菜单（保留全部订单） -->
<div class="user-menu">
    <a href="/orders.php">
        <span class="left">
            <span class="icon"><span class="iconify" data-icon="lucide:clipboard-list" data-width="18"></span></span>
            全部订单
        </span>
        <span class="iconify" data-icon="lucide:chevron-right" data-width="18" style="color:#94a3b8;"></span>
    </a>
</div>

<!-- 退出登录 -->
<div style="margin-top:24px;">
    <a href="/logout.php" class="btn btn-outline btn-block" style="color:#ef4444; border-color:#fecaca;">
        <span class="iconify" data-icon="lucide:log-out" data-width="18"></span>
        退出登录
    </a>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout_front.php';
