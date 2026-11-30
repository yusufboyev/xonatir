<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$latestNewOrderId = 0;
foreach (store_load()['orders'] ?? [] as $order) {
    if (($order['status'] ?? 'new') === 'new') {
        $latestNewOrderId = max($latestNewOrderId, (int)($order['id'] ?? 0));
    }
}

echo json_encode(['latest_new_order_id' => $latestNewOrderId]);
