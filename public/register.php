<?php
/**
 * 前台注册 - VOYAGE 风格
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::init();

if (UserAuth::isLoggedIn()) {
    header('Location: ' . ($_GET['redirect'] ?? '/'));
    exit;
}

$error = '';
$username = '';
$nickname = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $nickname = trim($_POST['nickname'] ?? '');
    $err = UserAuth::register($username, $password, $nickname);
    if ($err !== null) {
        $error = $err;
    } else {
        UserAuth::login($username, $password);
        header('Location: ' . ($_GET['redirect'] ?? '/'));
        exit;
    }
}

$redirect = $_GET['redirect'] ?? '/';
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>注册 - 手机商城</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
<style>
body { font-family: 'Inter', sans-serif; }
</style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6 selection:bg-emerald-600 selection:text-white">
    <!-- 背景装饰 -->
    <div class="fixed inset-0 z-0 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-100 via-slate-50 to-white"></div>
        <div class="absolute top-20 left-0 w-[400px] h-[400px] bg-emerald-100/40 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-20 right-0 w-[300px] h-[300px] bg-indigo-100/40 rounded-full blur-3xl opacity-50"></div>
    </div>
    
    <!-- 注册卡片 -->
    <div class="relative z-10 w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8">
            <!-- Logo -->
            <div class="flex items-center justify-center gap-3 mb-8">
                <div class="w-10 h-10 bg-slate-900 text-white flex items-center justify-center rounded-xl">
                    <span class="iconify" data-icon="lucide:shopping-bag" data-width="22"></span>
                </div>
                <span class="text-xl font-semibold tracking-tight text-slate-900">手机商城</span>
            </div>
            
            <!-- 标题 -->
            <div class="text-center mb-8">
                <h1 class="text-2xl font-semibold text-slate-900 tracking-tight mb-2">创建账户</h1>
                <p class="text-sm text-slate-500">注册新账户，享受更多优惠</p>
            </div>
            
            <?php if ($error): ?>
            <div class="flex items-center gap-3 px-4 py-3 bg-red-50 border border-red-100 rounded-xl text-sm text-red-600 mb-6">
                <span class="iconify" data-icon="lucide:alert-circle" data-width="18"></span>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <form method="post" action="?redirect=<?= urlencode($redirect) ?>" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">账号</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <span class="iconify" data-icon="lucide:user" data-width="18"></span>
                        </div>
                        <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" 
                            placeholder="请输入账号（至少3个字符）" required minlength="3"
                            class="w-full h-12 pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white transition-all">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">密码（至少6位）</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <span class="iconify" data-icon="lucide:lock" data-width="18"></span>
                        </div>
                        <input type="password" name="password" placeholder="请输入密码" required minlength="6"
                            class="w-full h-12 pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white transition-all">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">昵称（选填）</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <span class="iconify" data-icon="lucide:smile" data-width="18"></span>
                        </div>
                        <input type="text" name="nickname" value="<?= htmlspecialchars($nickname) ?>" 
                            placeholder="给自己取个昵称吧"
                            class="w-full h-12 pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white transition-all">
                    </div>
                </div>
                
                <button type="submit" class="w-full h-12 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/20">
                    <span class="iconify" data-icon="lucide:user-plus" data-width="18"></span>
                    立即注册
                </button>
            </form>
            
            <!-- 底部链接 -->
            <div class="mt-8 pt-6 border-t border-slate-100 space-y-3">
                <a href="/login.php?redirect=<?= urlencode($redirect) ?>" class="flex items-center justify-center gap-2 text-sm text-slate-600 hover:text-emerald-600 transition-colors">
                    <span class="iconify" data-icon="lucide:log-in" data-width="16"></span>
                    已有账号？立即登录
                </a>
                <a href="/" class="flex items-center justify-center gap-2 text-sm text-slate-400 hover:text-slate-600 transition-colors">
                    <span class="iconify" data-icon="lucide:arrow-left" data-width="16"></span>
                    返回首页
                </a>
            </div>
        </div>
    </div>
</body>
</html>
