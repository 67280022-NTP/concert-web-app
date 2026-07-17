<?php
// Single source of truth for zone pricing / round dates, shared between
// api.php (server-side price calculation) and ticket-app.php (rendering).

const ZONE_MULTIPLIER = ['VIP' => 1.44, 'GA' => 1.0, 'DE' => 0.55];
const PAYMENT_FEE_THB = 20; // flat fee added on top for promptpay/card, matches old UI (+20 THB)
const SEATS_PER_ZONE  = 36; // 6x6 grid, matches renderSeatGrid() in ticket-app.php

const ROUND_NAMES = [
    1 => ['date' => '17 ตุลาคม 2569', 'label' => 'เสาร์ 17 ต.ค. (รอบที่ 1)'],
    2 => ['date' => '18 ตุลาคม 2569', 'label' => 'อาทิตย์ 18 ต.ค. (รอบที่ 2)'],
    3 => ['date' => '19 ตุลาคม 2569', 'label' => 'จันทร์ 19 ต.ค. (รอบที่ 3)'],
];

function zone_unit_price(int $basePrice, string $zone): int {
    $mult = ZONE_MULTIPLIER[$zone] ?? 1.0;
    return (int) round($basePrice * $mult);
}

function generate_ticket_code(): string {
    return 'NF' . strtoupper(bin2hex(random_bytes(4)));
}
