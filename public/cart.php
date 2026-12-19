<?php
declare(strict_types=1);
require __DIR__ . '/../src/web.php';
require __DIR__ . '/../src/orders.php';
$_SESSION['cart'] ??= [];
$error = '';
if (isPost()) {
    $action = input($_POST, 'action');
    if ($action === 'apply_coupon') {
        if (input($_POST, 'coupon_code') !== COUPON_CODE) {
            $error = 'クーポンコードを確認してください。';
        } else {
            $_SESSION['coupon_code'] = COUPON_CODE;
        }
    } elseif ($action === 'remove_coupon') {
        unset($_SESSION['coupon_code']);
    } else {
        $id = integer(input($_POST, 'id')) ?? 0;
        $item = product($id);
        $quantity = integer(input($_POST, 'quantity'), 0);
        if ($action === 'remove') {
            unset($_SESSION['cart'][$id]);
        } elseif (
            !$item ||
            $quantity === null ||
            $quantity < 1 ||
            !in_array($action, ['add', 'set'], true)
        ) {
            $error = '商品と数量を確認してください。';
        } else {
            $new = $action === 'add' ? ($_SESSION['cart'][$id] ?? 0) + $quantity : $quantity;
            if ($new > MAX_QUANTITY_PER_PRODUCT) {
                $error = '同じ商品は1注文につき' . MAX_QUANTITY_PER_PRODUCT . '個までです。';
            } elseif ($new > $item['stock']) {
                $error = '在庫を超える数量は指定できません。';
            } else {
                $_SESSION['cart'][$id] = $new;
            }
        }
    }
    if ($error === '') {
        unset($_SESSION['checkout']);
        if (!$_SESSION['cart']) {
            unset($_SESSION['gift_wrap'], $_SESSION['coupon_code']);
        }
        redirect('/cart.php');
    }
}
$rows = cartRows($_SESSION['cart']);
pageStart('カート');
?>
<h1>カート</h1><?php if ($error): ?>
<p class="error" role="alert"><?= h($error) ?></p>
<?php endif; ?>
<?php if (!$rows): ?><p>カートは空です。</p>
<a href="/">商品を探す</a>
<?php else:
    $pricing = cartPricing($rows, $_SESSION['gift_wrap'] ?? false, $_SESSION['coupon_code'] ?? null);
    foreach ($rows as $row): ?>
<article class="cartrow">
    <div class="photo thumb <?= h($row['photo']) ?>"></div>
    <div>
        <a href="/product.php?id=<?= $row['id'] ?>"><?= h($row['name']) ?></a>
        <p><?= yen($row['unit']) ?> / 点</p>
    </div>
    <form class="inline" method="post"><?= csrfField() ?>
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <label>数量
            <input type="number" name="quantity" min="1" max="<?= min($row['stock'], MAX_QUANTITY_PER_PRODUCT) ?>" value="<?= $row['quantity'] ?>" required>
        </label>
        <button name="action" value="set" class="secondary">更新</button>
        <button name="action" value="remove" class="link" formnovalidate>削除</button>
    </form>
</article>
<?php endforeach; ?>
<form class="inline" method="post"><?= csrfField() ?>
    <?php if ($pricing['coupon_code'] !== null): ?>
        <span><?= h($pricing['coupon_code']) ?> 適用中</span>
        <button name="action" value="remove_coupon" class="secondary">クーポンを解除</button>
    <?php else: ?>
        <label>クーポンコード <input name="coupon_code" required></label>
        <button name="action" value="apply_coupon" class="secondary">クーポンを適用</button>
    <?php endif; ?>
</form>
<section class="summary">
    <?php productSummary($pricing); ?>
    <p>送料 <b><?= yen($pricing['shipping']) ?></b></p>
    <?php if ($pricing['shipping'] === 0): ?>
        <p>通常送料は無料です。</p>
    <?php elseif ($pricing['coupon_code'] === null): ?>
        <p>あと<?= number_format(FREE_SHIPPING_THRESHOLD - $pricing['subtotal']) ?>円で通常送料が無料になります。</p>
    <?php else: ?>
        <p>値引き後の商品合計が<?= number_format(FREE_SHIPPING_THRESHOLD) ?>円以上で通常送料が無料になります。</p>
    <?php endif; ?>
    <?php if ($pricing['gift_fee']): ?><p>のし付きギフト包装 <b><?= yen($pricing['gift_fee']) ?></b></p><?php endif; ?>
    <p>お支払い合計 <strong><?= yen(orderTotal($pricing)) ?></strong></p>
    <a class="button" href="/checkout.php">注文手続きへ</a>
</section>
<?php endif; pageEnd(); ?>
