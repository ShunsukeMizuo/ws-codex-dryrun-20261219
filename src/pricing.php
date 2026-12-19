<?php
declare(strict_types=1);

function unitPrice(int $base, string $taxClass): int
{
    return intdiv($base * ($taxClass === '食品' ? 108 : 110), 100);
}

function shippingFee(int $subtotal): int
{
    return $subtotal >= 5000 ? 0 : 880;
}

const GIFT_WRAP_FEE = 330;

function cartAmounts(array $rows, bool $giftWrap): array
{
    $subtotal = 0;
    foreach ($rows as $row) {
        $subtotal += $row['unit'] * $row['quantity'];
    }
    $shipping = shippingFee($subtotal);
    $giftFee = $giftWrap ? GIFT_WRAP_FEE : 0;
    $total = $subtotal + $shipping + $giftFee;
    return compact('subtotal', 'shipping', 'giftFee', 'total');
}
