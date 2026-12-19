<?php
declare(strict_types=1);

const COUPON_CODE = 'SANUKI10';
const FREE_SHIPPING_THRESHOLD = 5000;

function unitPrice(int $base, string $taxClass): int
{
    return intdiv($base * ($taxClass === '食品' ? 108 : 110), 100);
}

function giftFee(bool $giftWrap): int
{
    return $giftWrap ? 330 : 0;
}

function shippingFee(int $subtotal): int
{
    return $subtotal >= FREE_SHIPPING_THRESHOLD ? 0 : 880;
}

function orderTotal(array $order): int
{
    return $order['subtotal'] - ($order['discount'] ?? 0)
        + $order['shipping'] + ($order['cold_fee'] ?? 0) + ($order['gift_fee'] ?? 0);
}

function cartPricing(array $rows, bool $giftWrap, ?string $couponCode): array
{
    if ($couponCode === '') {
        $couponCode = null;
    }
    if ($couponCode !== null && $couponCode !== COUPON_CODE) {
        throw new DomainException('クーポンコードを確認してください。');
    }
    $subtotal = 0;
    $eligible = 0;
    $hasChilled = false;
    foreach ($rows as $row) {
        $hasChilled = $hasChilled || $row['chilled'];
        $line = $row['unit'] * $row['quantity'];
        $subtotal += $line;
        if ($row['tax_class'] !== 'お酒') {
            $eligible += $line;
        }
    }
    $discount = $couponCode === null ? 0 : intdiv($eligible, 10);
    return [
        'subtotal' => $subtotal,
        'coupon_code' => $couponCode,
        'discount' => $discount,
        'shipping' => shippingFee($subtotal - $discount),
        'cold_fee' => $hasChilled ? 330 : 0,
        'gift_fee' => giftFee($giftWrap),
    ];
}
