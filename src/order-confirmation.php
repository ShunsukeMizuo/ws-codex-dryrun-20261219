<?php
declare(strict_types=1);
require_once __DIR__ . '/pricing.php';

function orderConfirmation(int $viewerId, array $order): ?array
{
    if ($viewerId < 1 || $viewerId !== (int) ($order['member_id'] ?? 0)) {
        return null;
    }

    return [
        'order' => $order,
        'total' => orderTotal($order),
        'delivery_note' => htmlspecialchars($order['note'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
    ];
}
