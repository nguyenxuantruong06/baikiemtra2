<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/models/Product.php';
require_once __DIR__ . '/app/models/Order.php';
require_once __DIR__ . '/app/controllers/ShopController.php';

try {
    $db = (new Database())->connect();
    $shop = new ShopController($db);
    $action = $_GET['action'] ?? 'home';

    switch ($action) {
        case 'add': $shop->addToCart(); break;
        case 'cart': $shop->cart(); break;
        case 'remove': $shop->removeFromCart(); break;
        case 'checkout': $shop->checkout(); break;
        case 'place-order': $shop->placeOrder(); break;
        case 'success': $shop->success(); break;
        default: $shop->index(); break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h2>Lỗi kết nối cơ sở dữ liệu</h2>';
    echo '<p>Hãy kiểm tra MySQL đã chạy và đã import database/shop_db.sql trong phpMyAdmin.</p>';
}
