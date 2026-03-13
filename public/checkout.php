<?php
/**
 * 确认订单页面：填写地址 + 商品明细 + 提交
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::init();
UserAuth::requireLogin();

$userId = UserAuth::getUserId();
$pdo = Db::get();

$stmt = $pdo->prepare('SELECT c.id, c.product_id, c.quantity, p.name, p.price, p.image_url, p.stock FROM cart c JOIN product p ON c.product_id = p.id WHERE c.user_id = ? AND p.status = 1');
$stmt->execute([$userId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($items)) {
    header('Location: /cart.php');
    exit;
}

$totalAmount = 0;
$totalCount = 0;
foreach ($items as &$item) {
    $item['final_qty'] = min((int)$item['quantity'], (int)$item['stock']);
    $totalAmount += (float)$item['price'] * $item['final_qty'];
    $totalCount += $item['final_qty'];
}
unset($item);

$error = '';
$consignee = '';
$phone = '';
$address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consignee = trim($_POST['consignee'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if ($consignee === '') {
        $error = '请填写收货人姓名';
    } elseif ($phone === '' || !preg_match('/^1[3-9]\d{9}$/', $phone)) {
        $error = '请填写正确的手机号码';
    } elseif ($address === '') {
        $error = '请填写收货地址';
    } else {
        $pdo->beginTransaction();
        try {
            $shippingInfo = json_encode([
                'consignee' => $consignee,
                'phone' => $phone,
                'address' => $address
            ], JSON_UNESCAPED_UNICODE);
            
            $stmt = $pdo->prepare('INSERT INTO `order` (user_id, total_amount, status, shipping_info) VALUES (?, ?, ?, ?)');
            $stmt->execute([$userId, $totalAmount, 'paid', $shippingInfo]);
            $orderId = (int) $pdo->lastInsertId();
            
            foreach ($items as $item) {
                $qty = $item['final_qty'];
                $price = (float)$item['price'];
                $pdo->prepare('INSERT INTO order_item (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)')->execute([$orderId, $item['product_id'], $qty, $price]);
            }
            
            $pdo->prepare('DELETE FROM cart WHERE user_id = ?')->execute([$userId]);
            $pdo->commit();
            
            header('Location: /orders.php?ok=1');
            exit;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $error = '订单创建失败，请重试';
        }
    }
}

$pageTitle = '确认订单';
$currentTab = 'cart';
ob_start();
?>
<div class="card" style="margin-bottom:12px;">
    <div class="card-header">收货信息</div>
    <div class="card-body">
        <?php if ($error): ?>
        <div style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:12px; border-radius:8px; margin-bottom:16px; font-size:13px;">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>
        <form method="post" id="checkoutForm">
            <div class="form-group">
                <label class="form-label">收货人 <span style="color:#dc2626;">*</span></label>
                <input type="text" name="consignee" value="<?= htmlspecialchars($consignee) ?>" placeholder="请输入收货人姓名" required>
            </div>
            <div class="form-group">
                <label class="form-label">手机号码 <span style="color:#dc2626;">*</span></label>
                <input type="tel" name="phone" value="<?= htmlspecialchars($phone) ?>" placeholder="请输入11位手机号码" maxlength="11" required>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">收货地址 <span style="color:#dc2626;">*</span></label>
                <textarea name="address" rows="2" placeholder="请输入详细收货地址" required style="resize:none; padding:14px 16px;"><?= htmlspecialchars($address) ?></textarea>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-bottom:12px;">
    <div class="card-header">商品明细</div>
    <div style="padding:0;">
        <?php foreach ($items as $item): ?>
        <div class="cart-item">
            <div class="thumb">
                <?php if (!empty($item['image_url'])): ?>
                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="">
                <?php endif; ?>
            </div>
            <div class="detail">
                <div class="name"><?= htmlspecialchars($item['name']) ?></div>
                <div class="bottom">
                    <span class="price">¥<?= number_format((float)$item['price'], 2) ?></span>
                    <span style="color:#64748b; font-size:13px;">×<?= $item['final_qty'] ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card" style="margin-bottom:100px;">
    <div class="card-body">
        <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0;">
            <span style="color:#64748b;">商品件数</span>
            <span style="font-weight:500;"><?= $totalCount ?> 件</span>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-top:1px solid #f1f5f9;">
            <span style="color:#64748b;">商品总价</span>
            <span style="font-weight:500;">¥<?= number_format($totalAmount, 2) ?></span>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-top:1px solid #f1f5f9;">
            <span style="color:#64748b;">运费</span>
            <span style="color:#10b981; font-weight:500;">免运费</span>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-top:1px solid #e2e8f0; margin-top:8px;">
            <span style="font-weight:600;">应付总额</span>
            <span style="font-size:20px; font-weight:600; color:#dc2626;">¥<?= number_format($totalAmount, 2) ?></span>
        </div>
    </div>
</div>

<div class="cart-footer">
    <div>
        <div class="total-label">共 <?= $totalCount ?> 件商品</div>
        <div class="total-price">¥<?= number_format($totalAmount, 2) ?></div>
    </div>
    <button type="submit" form="checkoutForm" class="btn-checkout">
        提交订单
        <span class="iconify" data-icon="lucide:check" data-width="16"></span>
    </button>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout_front.php';
