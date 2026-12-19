# 店舗アプリの改修

- 作業前に `docs/shop-rules.md` を読む。依頼された機能を順番に実装する。
- 料金計算は `src/pricing.php`、カートは `public/cart.php`、注文手続きは `public/checkout.php`、注文の確定は `src/orders.php` にある。
- 配布テストの期待値は維持する。コミットと公開は参加者が行う。
- 作業を終える前に `vendor/bin/phpunit tests` を実行し、すべてのテストが通ることを確認する。
