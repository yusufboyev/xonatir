<?php
// Compatibility alias: some links use cart.php; the shop cart is order.php.
require_once __DIR__ . '/config/db.php';
header('Location: order.php', true, 302);
exit;
