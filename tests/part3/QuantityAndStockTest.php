<?php
declare(strict_types=1);

require_once __DIR__ . '/../part2/WorkshopOrderTestCase.php';

final class QuantityAndStockTest extends WorkshopOrderTestCase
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

    public function testCartPreviewLeavesStockUnchanged(): void
    {
        cartAmounts(cartRows([1 => 10, 2 => 2]), false);
        self::assertSame([20, 20], $this->stocks());
    }

    public function testTenPerProductIsAllowedAndOnlyConfirmedQuantitiesAreDeducted(): void
    {
        $this->placeOrder([1 => 10, 2 => 2]);
        self::assertSame([10, 18], $this->stocks());
    }

    public function testLimitResetsForNextOrderAndExactStockIsEnough(): void
    {
        $this->placeOrder([1 => 10]);
        $this->placeOrder([1 => 10]);
        self::assertSame([0, 20], $this->stocks());
    }

    public function testElevenOfOneProductRejectsEntireOrderEvenWithEnoughStock(): void
    {
        $this->assertOrderRejected([1 => 2, 2 => 11], [20, 20]);
    }

    public function testInsufficientStockRejectsEntireOrderWithinLimit(): void
    {
        query('UPDATE products SET stock=9 WHERE id=2');
        $this->assertOrderRejected([1 => 2, 2 => 10], [20, 9]);
    }

    private function assertOrderRejected(array $cart, array $expectedStocks): void
    {
        try {
            $this->placeOrder($cart);
            self::fail('注文が確定されました。');
        } catch (DomainException) {
            self::assertSame($expectedStocks, $this->stocks());
            self::assertSame(0, (int) query('SELECT COUNT(*) FROM orders')->fetchColumn());
            self::assertSame(0, (int) query('SELECT COUNT(*) FROM order_items')->fetchColumn());
        }
    }
}
