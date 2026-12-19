<?php
declare(strict_types=1);
require __DIR__ . '/../../src/web.php';
requireMember(true);

$months = query(
    "SELECT DATE_FORMAT(ordered_at, '%Y-%m') AS order_month,
            COUNT(*) AS order_count,
            SUM(subtotal - discount) AS product_total,
            SUM(shipping) AS shipping_total,
            SUM(cold_fee) AS cold_total,
            SUM(gift_fee) AS gift_total,
            SUM(subtotal - discount + shipping + cold_fee + gift_fee) AS payment_total
     FROM orders
     GROUP BY order_month
     ORDER BY order_month DESC",
)->fetchAll();
pageStart('月別売上集計');
?>
<a class="back" href="/admin/index.php">← 商品管理</a>
<h1>月別売上集計</h1>
<?php if (!$months): ?>
<p>注文はまだありません。</p>
<?php else: ?>
<div class="tablewrap">
    <table>
        <caption>注文日を基準に集計しています。金額はすべて税込です。</caption>
        <thead>
            <tr>
                <th scope="col">注文月</th>
                <th scope="col">注文件数</th>
                <th scope="col">商品合計（値引き後）</th>
                <th scope="col">通常送料合計</th>
                <th scope="col">クール便料金合計</th>
                <th scope="col">包装料合計</th>
                <th scope="col">お支払い合計</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($months as $month): ?>
            <tr>
                <th scope="row"><?= h($month['order_month']) ?></th>
                <td><?= number_format((int) $month['order_count']) ?>件</td>
                <td><?= yen((int) $month['product_total']) ?></td>
                <td><?= yen((int) $month['shipping_total']) ?></td>
                <td><?= yen((int) $month['cold_total']) ?></td>
                <td><?= yen((int) $month['gift_total']) ?></td>
                <td><?= yen((int) $month['payment_total']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
<?php pageEnd(); ?>
