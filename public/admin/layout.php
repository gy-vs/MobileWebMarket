<?php
/**
 * 后台统一布局 - VOYAGE 风格
 * 使用前需已调用 AdminAuth::requireLogin()，并定义 $pageTitle、$content
 */
if (!isset($pageTitle) || !isset($content)) {
    throw new RuntimeException('layout 需要 $pageTitle 与 $content');
}
$admin = AdminAuth::getAdmin();
$current = $_SERVER['SCRIPT_NAME'] ?? '';
$nav = [
    ['url' => '/admin/', 'label' => '仪表盘', 'icon' => 'lucide:layout-dashboard'],
    ['url' => '/admin/category/', 'label' => '分类管理', 'icon' => 'lucide:folder-tree'],
    ['url' => '/admin/banner/', 'label' => '轮播图', 'icon' => 'lucide:image'],
    ['url' => '/admin/product/', 'label' => '商品管理', 'icon' => 'lucide:package'],
    ['url' => '/admin/order/', 'label' => '订单管理', 'icon' => 'lucide:clipboard-list'],
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> - 手机商城后台</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconify -->
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="selection:bg-emerald-600 selection:text-white">
    <div class="layout">
        <!-- 侧边栏 -->
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">
                    <span class="iconify" data-icon="lucide:shopping-bag" data-width="18"></span>
                </div>
                <span class="brand-text">手机商城</span>
            </div>
            <nav class="nav">
                <?php foreach ($nav as $item):
                    $active = ($item['url'] === '/admin/' && ($current === '/admin/index.php' || $current === '/admin/')) || ($item['url'] !== '/admin/' && strpos($current, $item['url']) === 0);
                ?>
                    <a href="<?= htmlspecialchars($item['url']) ?>" class="<?= $active ? 'active' : '' ?>">
                        <span class="icon iconify" data-icon="<?= $item['icon'] ?>" data-width="18"></span>
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="logout">
                <a href="/admin/logout.php">
                    <span class="icon iconify" data-icon="lucide:log-out" data-width="18"></span>
                    退出登录
                </a>
            </div>
        </aside>
        
        <!-- 主区域 -->
        <div class="main">
            <!-- 顶栏 -->
            <header class="topbar">
                <span class="title"><?= htmlspecialchars($pageTitle) ?></span>
                <div class="user">
                    <span class="user-name"><?= htmlspecialchars($admin['username']) ?></span>
                    <a href="/admin/logout.php">退出</a>
                </div>
            </header>
            
            <!-- 内容区 -->
            <main class="content">
                <?= $content ?>
            </main>
        </div>
    </div>

    <!-- 通用确认弹窗 -->
    <div class="confirm-modal-overlay" id="confirmModal" style="display:none;">
        <div class="confirm-modal-box">
            <div class="confirm-modal-header">
                <span class="iconify" data-icon="lucide:alert-triangle" data-width="22" style="color:#f59e0b;"></span>
                <span id="confirmModalTitle">确认操作</span>
            </div>
            <div class="confirm-modal-body">
                <p id="confirmModalMessage">确定要执行此操作吗？</p>
            </div>
            <div class="confirm-modal-footer">
                <button type="button" class="confirm-modal-btn confirm-modal-btn-cancel" id="confirmModalCancel">取消</button>
                <button type="button" class="confirm-modal-btn confirm-modal-btn-confirm" id="confirmModalConfirm">确定</button>
            </div>
        </div>
    </div>

    <style>
    .confirm-modal-overlay { position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.4); display:flex; align-items:center; justify-content:center; z-index:9999; backdrop-filter:blur(4px); }
    .confirm-modal-box { background:#fff; border-radius:16px; width:400px; max-width:90%; overflow:hidden; animation:confirmModalIn 0.2s ease; box-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1); }
    @keyframes confirmModalIn { from { opacity:0; transform:scale(0.95) translateY(-10px); } to { opacity:1; transform:scale(1) translateY(0); } }
    .confirm-modal-header { display:flex; align-items:center; gap:12px; padding:24px 24px 0; font-size:16px; font-weight:600; color:#0f172a; }
    .confirm-modal-body { padding:16px 24px 24px; color:#64748b; font-size:14px; line-height:1.6; }
    .confirm-modal-footer { display:flex; gap:12px; padding:16px 24px 24px; justify-content:flex-end; }
    .confirm-modal-btn { padding:10px 20px; border:none; border-radius:8px; font-size:14px; font-weight:500; cursor:pointer; transition:all 0.2s; }
    .confirm-modal-btn-cancel { background:#f1f5f9; color:#64748b; }
    .confirm-modal-btn-cancel:hover { background:#e2e8f0; color:#475569; }
    .confirm-modal-btn-confirm { background:#ef4444; color:#fff; }
    .confirm-modal-btn-confirm:hover { background:#dc2626; }
    </style>

    <script>
    (function() {
        const modal = document.getElementById('confirmModal');
        const titleEl = document.getElementById('confirmModalTitle');
        const msgEl = document.getElementById('confirmModalMessage');
        const cancelBtn = document.getElementById('confirmModalCancel');
        const confirmBtn = document.getElementById('confirmModalConfirm');
        let pendingHref = null;

        window.showConfirmModal = function(options) {
            titleEl.textContent = options.title || '确认操作';
            msgEl.textContent = options.message || '确定要执行此操作吗？';
            pendingHref = options.href || null;
            modal.style.display = 'flex';
        };

        cancelBtn.addEventListener('click', function() {
            modal.style.display = 'none';
            pendingHref = null;
        });

        confirmBtn.addEventListener('click', function() {
            if (pendingHref) {
                window.location.href = pendingHref;
            }
            modal.style.display = 'none';
            pendingHref = null;
        });

        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                pendingHref = null;
            }
        });

        document.addEventListener('click', function(e) {
            const link = e.target.closest('[data-confirm]');
            if (link) {
                e.preventDefault();
                showConfirmModal({
                    title: link.dataset.confirmTitle || '确认删除',
                    message: link.dataset.confirm,
                    href: link.href
                });
            }
        });
    })();
    </script>
</body>
</html>
