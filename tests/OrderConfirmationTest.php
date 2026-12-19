<?php
declare(strict_types=1);

require_once __DIR__ . '/part2/WorkshopOrderTestCase.php';
require_once __DIR__ . '/../src/order-detail.php';

final class OrderConfirmationTest extends WorkshopOrderTestCase
{
    private const MEMBER_A = ['id' => 1, 'email' => 'member-a@example.test', 'name' => '会員A'];
    private const MEMBER_B = ['id' => 2, 'email' => 'member-b@example.test', 'name' => '会員B'];

    public function testSampleOrderIsPrivateAndShowsLiteralTags(): void
    {
        $order = loadOrderDetail(self::MEMBER_B, 2);
        self::assertNotNull($order);
        self::assertNull(loadOrderDetail(self::MEMBER_A, 2));
        self::assertNull(orderConfirmation(1, $order));
        $confirmation = orderConfirmation(2, $order);
        self::assertNotNull($confirmation);
        self::assertSame('&lt;b&gt;不在時は宅配ボックスへ&lt;/b&gt;', $confirmation['delivery_note']);
    }

    public function testNewOrderIsPrivateAndShowsLiteralTags(): void
    {
        $cart = [1 => 1];
        $note = '<b>玄関</b> & &lt;受付&gt;';
        $id = createOrder(
            1, $cart, bin2hex(random_bytes(16)), cartSignature(cartRows($cart)), '架空のお届け先', '', $note,
        );
        $order = loadOrderDetail(self::MEMBER_A, $id);
        self::assertNotNull($order);
        self::assertSame($note, $order['note']);
        self::assertNull(loadOrderDetail(self::MEMBER_B, $id));
        self::assertNull(orderConfirmation(2, $order));
        $confirmation = orderConfirmation(1, $order);
        self::assertNotNull($confirmation);
        self::assertSame('&lt;b&gt;玄関&lt;/b&gt; &amp; &amp;lt;受付&amp;gt;', $confirmation['delivery_note']);
    }
}
