<?php
declare(strict_types=1);

require_once __DIR__ . '/../part2/WorkshopOrderTestCase.php';

final class QuantityBoundaryTest extends WorkshopOrderTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        query('UPDATE products SET stock=20 WHERE id IN (1, 2)');
    }

    private function stocks(): array
    {
        return array_map('intval', query(
            'SELECT stock FROM products WHERE id IN (1, 2) ORDER BY id',
        )->fetchAll(PDO::FETCH_COLUMN));
    }

    public function testQ1TenDryNoodlesAloneAreAccepted(): void
    {
        $this->placeOrder([1 => 10]);
        self::assertSame([10, 20], $this->stocks());
    }

    public function testQ2ElevenDryNoodlesAreRejectedWithoutChangingStockOrTotal(): void
    {
        $cart = [1 => 11];
        $stocks = $this->stocks();
        $total = cartAmounts(cartRows($cart), false)['total'];

        try {
            $this->placeOrder($cart);
            self::fail('乾麺11個の注文が確定されました。');
        } catch (DomainException) {
            self::assertSame($stocks, $this->stocks());
            self::assertSame($total, cartAmounts(cartRows($cart), false)['total']);
            self::assertSame(0, (int) query('SELECT COUNT(*) FROM orders')->fetchColumn());
            self::assertSame(0, (int) query('SELECT COUNT(*) FROM order_items')->fetchColumn());
        }
    }

    public function testQ3TenDryAndTenSemiFreshNoodlesAreAcceptedTogether(): void
    {
        $this->placeOrder([1 => 10, 2 => 10]);
        self::assertSame([10, 10], $this->stocks());
        self::assertSame(1, (int) query('SELECT COUNT(*) FROM orders')->fetchColumn());
    }
}
