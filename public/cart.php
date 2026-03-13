<?php
/**
 * 购物车 - VOYAGE 风格
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Bootstrap.php';
require_once dirname(__DIR__) . '/app/UserAuth.php';
UserAuth::init();

$pageTitle = '购物车';
$currentTab = 'cart';

if (!UserAuth::isLoggedIn()) {
    ob_start();
    ?>
    <div class="empty-tip">
        <div class="icon">
            <span class="iconify" data-icon="lucide:shopping-cart" data-width="40"></span>
        </div>
        <p>登录后查看购物车</p>
        <a href="/login.php?redirect=<?= urlencode('/cart.php') ?>" class="btn btn-primary">
            立即登录
        </a>
    </div>
    <?php
    $content = ob_get_clean();
    include __DIR__ . '/layout_front.php';
    exit;
}

$userId = UserAuth::getUserId();
$pdo = Db::get();
$items = $pdo->prepare('SELECT c.id, c.product_id, c.quantity, p.name, p.price, p.image_url, p.stock FROM cart c JOIN product p ON c.product_id = p.id WHERE c.user_id = ? AND p.status = 1');
$items->execute([$userId]);
$items = $items->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $cartId = (int) ($_POST['cart_id'] ?? 0);
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    if (!$isAjax) {
        $isAjax = strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false || 
                  strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/x-www-form-urlencoded') !== false && 
                  empty($_SERVER['HTTP_REFERER']);
    }
    $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'text/html') === false);
    
    if ($action === 'update' && $cartId > 0) {
        $qty = max(0, (int)($_POST['quantity'] ?? 0));
        $ci = $pdo->prepare('SELECT c.quantity, p.stock FROM cart c JOIN product p ON c.product_id = p.id WHERE c.id = ? AND c.user_id = ?');
        $ci->execute([$cartId, $userId]);
        $ci = $ci->fetch(PDO::FETCH_ASSOC);
        if ($ci && $qty > 0) {
            $qty = min($qty, (int)$ci['stock']);
            $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?')->execute([$qty, $cartId, $userId]);
        } elseif ($qty === 0) {
            $pdo->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?')->execute([$cartId, $userId]);
        }
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['ok' => true, 'qty' => $qty]);
            exit;
        }
        header('Location: /cart.php');
        exit;
    }
    if ($action === 'delete' && $cartId > 0) {
        $pdo->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?')->execute([$cartId, $userId]);
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['ok' => true]);
            exit;
        }
        header('Location: /cart.php');
        exit;
    }
}

$totalAmount = 0;
$totalCount = 0;
foreach ($items as $i) {
    $totalAmount += (float)$i['price'] * (int)$i['quantity'];
    $totalCount += (int)$i['quantity'];
}

ob_start();
?>
<?php if (empty($items)): ?>
<div class="empty-tip">
    <div class="icon">
        <span class="iconify" data-icon="lucide:shopping-cart" data-width="40"></span>
    </div>
    <p>购物车是空的</p>
    <a href="/" class="btn btn-primary">去逛逛</a>
</div>
<?php else: ?>
<div class="card" style="padding:0; margin-bottom:80px;" id="cart-list">
<?php foreach ($items as $item): ?>
    <div class="cart-item" data-cart-id="<?= (int)$item['id'] ?>" data-price="<?= (float)$item['price'] ?>" data-stock="<?= (int)$item['stock'] ?>">
        <div class="thumb">
            <?php if (!empty($item['image_url'])): ?>
            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="">
            <?php endif; ?>
        </div>
        <div class="detail">
            <div>
                <div class="name"><?= htmlspecialchars($item['name']) ?></div>
                <span class="stock-warning" style="color:#f59e0b; font-size:11px; display:<?= (int)$item['stock'] < (int)$item['quantity'] ? 'inline' : 'none' ?>;">
                    库存不足(仅剩<span class="stock-num"><?= (int)$item['stock'] ?></span>件)
                </span>
            </div>
            <div class="bottom">
                <span class="price">¥<?= number_format((float)$item['price'], 2) ?></span>
                <div class="qty-control">
                    <button type="button" class="qty-btn" data-action="decrease">－</button>
                    <span class="qty-value"><?= (int)$item['quantity'] ?></span>
                    <button type="button" class="qty-btn" data-action="increase">＋</button>
                </div>
            </div>
        </div>
        <button type="button" class="delete-btn" style="background:none; border:none; color:#94a3b8; cursor:pointer; padding:8px; margin-left:8px;">
            <span class="iconify" data-icon="lucide:trash-2" data-width="18"></span>
        </button>
    </div>
<?php endforeach; ?>
</div>

<!-- 底部结算栏 -->
<div class="cart-footer">
    <div>
        <div class="total-label">共 <span id="total-count"><?= $totalCount ?></span> 件商品</div>
        <div class="total-price">¥<span id="total-amount"><?= number_format($totalAmount, 2) ?></span></div>
    </div>
    <a href="/checkout.php" class="btn-checkout">
        去结算
        <span class="iconify" data-icon="lucide:arrow-right" data-width="16" style="margin-left:4px;"></span>
    </a>
</div>

<!-- 自定义确认弹窗 -->
<div class="modal-overlay" id="deleteModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <span class="iconify" data-icon="lucide:alert-circle" data-width="24" style="color:#f59e0b;"></span>
            <span>确认删除</span>
        </div>
        <div class="modal-body">
            <p>确定要删除该商品吗？</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-btn modal-btn-cancel" id="modalCancel">取消</button>
            <button type="button" class="modal-btn modal-btn-confirm" id="modalConfirm">确定</button>
        </div>
    </div>
</div>

<style>
.modal-overlay { position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center; z-index:1000; }
.modal-box { background:#fff; border-radius:16px; width:90%; max-width:320px; overflow:hidden; animation:modalIn 0.2s ease; }
@keyframes modalIn { from { opacity:0; transform:scale(0.9); } to { opacity:1; transform:scale(1); } }
.modal-header { display:flex; align-items:center; gap:10px; padding:20px; font-size:16px; font-weight:600; color:#0f172a; border-bottom:1px solid #f1f5f9; }
.modal-body { padding:20px; color:#64748b; font-size:14px; }
.modal-footer { display:flex; gap:12px; padding:16px 20px; border-top:1px solid #f1f5f9; }
.modal-btn { flex:1; padding:12px; border:none; border-radius:8px; font-size:14px; font-weight:500; cursor:pointer; transition:all 0.2s; }
.modal-btn-cancel { background:#f1f5f9; color:#64748b; }
.modal-btn-cancel:hover { background:#e2e8f0; }
.modal-btn-confirm { background:#ef4444; color:#fff; }
.modal-btn-confirm:hover { background:#dc2626; }
.qty-btn:disabled { opacity:0.4; cursor:not-allowed; }
</style>

<script>
(function() {
    let pendingDeleteId = null;
    const modal = document.getElementById('deleteModal');
    const modalCancel = document.getElementById('modalCancel');
    const modalConfirm = document.getElementById('modalConfirm');

    function updateTotals() {
        let count = 0, amount = 0;
        document.querySelectorAll('.cart-item').forEach(item => {
            const qty = parseInt(item.querySelector('.qty-value').textContent) || 0;
            const price = parseFloat(item.dataset.price) || 0;
            count += qty;
            amount += qty * price;
        });
        document.getElementById('total-count').textContent = count;
        document.getElementById('total-amount').textContent = amount.toFixed(2);
    }

    function updateQuantity(cartId, newQty, callback) {
        fetch('/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=update&cart_id=' + cartId + '&quantity=' + newQty
        }).then(r => { if (callback) callback(); });
    }

    function deleteItem(cartId, callback) {
        fetch('/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=delete&cart_id=' + cartId
        }).then(r => { if (callback) callback(); });
    }

    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const item = this.closest('.cart-item');
            const cartId = item.dataset.cartId;
            const stock = parseInt(item.dataset.stock) || 0;
            const qtyEl = item.querySelector('.qty-value');
            let qty = parseInt(qtyEl.textContent) || 0;
            const action = this.dataset.action;

            if (action === 'increase') {
                if (qty < stock) qty++;
            } else {
                if (qty > 1) qty--;
            }

            qtyEl.textContent = qty;
            const warning = item.querySelector('.stock-warning');
            warning.style.display = qty > stock ? 'inline' : 'none';
            updateTotals();
            updateQuantity(cartId, qty);
        });
    });

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const item = this.closest('.cart-item');
            pendingDeleteId = item.dataset.cartId;
            modal.style.display = 'flex';
        });
    });

    modalCancel.addEventListener('click', function() {
        modal.style.display = 'none';
        pendingDeleteId = null;
    });

    modalConfirm.addEventListener('click', function() {
        if (!pendingDeleteId) return;
        const item = document.querySelector('.cart-item[data-cart-id="' + pendingDeleteId + '"]');
        deleteItem(pendingDeleteId, function() {
            if (item) item.remove();
            updateTotals();
            if (!document.querySelector('.cart-item')) {
                location.reload();
            }
        });
        modal.style.display = 'none';
        pendingDeleteId = null;
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
            pendingDeleteId = null;
        }
    });
})();
</script>
<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout_front.php';
