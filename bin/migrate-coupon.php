<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';

db()->exec('ALTER TABLE orders
    ADD COLUMN IF NOT EXISTS coupon_code VARCHAR(32) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS discount BIGINT UNSIGNED NOT NULL DEFAULT 0');
