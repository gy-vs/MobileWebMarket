<?php
/**
 * 后台登录页 - VOYAGE 风格
 */
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Bootstrap.php';

AdminAuth::init();

if (AdminAuth::isLoggedIn()) {
    header('Location: /admin/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = '请填写用户名和密码';
    } elseif (AdminAuth::login($username, $password)) {
        header('Location: /admin/');
        exit;
    } else {
        $error = '用户名或密码错误';
    }
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>后台登录 - 手机商城</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-6 selection:bg-emerald-600 selection:text-white">
    <!-- 背景装饰 -->
    <div class="fixed inset-0 z-0 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-800 via-slate-900 to-slate-950"></div>
        <div class="absolute top-20 right-0 w-[400px] h-[400px] bg-emerald-900/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 left-0 w-[300px] h-[300px] bg-indigo-900/20 rounded-full blur-3xl"></div>
        <!-- 网格背景 -->
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:60px_60px]"></div>
    </div>
    
    <!-- 登录卡片 -->
    <div class="relative z-10 w-full max-w-md">
        <div class="bg-slate-800/50 backdrop-blur-xl rounded-2xl border border-slate-700/50 p-8 shadow-2xl">
            <!-- Logo -->
            <div class="flex items-center justify-center gap-3 mb-8">
                <div class="w-10 h-10 bg-emerald-600 text-white flex items-center justify-center rounded-xl">
                    <span class="iconify" data-icon="lucide:shield" data-width="22"></span>
                </div>
                <span class="text-xl font-semibold tracking-tight text-white">管理后台</span>
            </div>
            
            <!-- 标题 -->
            <div class="text-center mb-8">
                <h1 class="text-2xl font-semibold text-white tracking-tight mb-2">管理员登录</h1>
                <p class="text-sm text-slate-400">请使用管理员账号登录系统</p>
            </div>
            
            <?php if ($error !== ''): ?>
            <div class="flex items-center gap-3 px-4 py-3 bg-red-500/10 border border-red-500/20 rounded-xl text-sm text-red-400 mb-6">
                <span class="iconify" data-icon="lucide:alert-circle" data-width="18"></span>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <form method="post" action="" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">用户名</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                            <span class="iconify" data-icon="lucide:user" data-width="18"></span>
                        </div>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" 
                            placeholder="请输入用户名" autocomplete="username" required
                            class="w-full h-12 pl-12 pr-4 bg-slate-900/50 border border-slate-700 rounded-xl text-sm font-medium text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">密码</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                            <span class="iconify" data-icon="lucide:lock" data-width="18"></span>
                        </div>
                        <input type="password" id="password" name="password" placeholder="请输入密码" autocomplete="current-password" required
                            class="w-full h-12 pl-12 pr-4 bg-slate-900/50 border border-slate-700 rounded-xl text-sm font-medium text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                </div>
                
                <button type="submit" class="w-full h-12 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/20">
                    <span class="iconify" data-icon="lucide:log-in" data-width="18"></span>
                    登录系统
                </button>
            </form>
            
        </div>
        
        <!-- 底部链接 -->
        <div class="mt-6 text-center">
            <a href="/" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-300 transition-colors">
                <span class="iconify" data-icon="lucide:arrow-left" data-width="16"></span>
                返回前台首页
            </a>
        </div>
    </div>
</body>
</html>
