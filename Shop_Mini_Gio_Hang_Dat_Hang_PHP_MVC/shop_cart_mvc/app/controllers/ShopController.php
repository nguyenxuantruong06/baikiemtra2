<?php
class ShopController {
    private Product $products;
    private Order $orders;

    public function __construct(PDO $db) {
        $this->products = new Product($db);
        $this->orders = new Order($db);
        $_SESSION['cart'] ??= [];
    }

    public function index(): void {
        $products = $this->products->all();
        require __DIR__ . '/../views/products.php';
    }

    public function addToCart(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('index.php');
        $id = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $product = $this->products->find($id);

        if (!$product || (int)$product['quantity'] < 1) {
            $_SESSION['message'] = 'Sản phẩm không tồn tại hoặc đã hết hàng.';
        } else {
            $oldQty = (int)($_SESSION['cart'][$id]['quantity'] ?? 0);
            $newQty = min($oldQty + $qty, (int)$product['quantity']);
            $_SESSION['cart'][$id] = [
                'id' => (int)$product['id'],
                'name' => $product['name'],
                'price' => (float)$product['price'],
                'quantity' => $newQty
            ];
            $_SESSION['message'] = 'Đã thêm sản phẩm vào giỏ hàng.';
        }
        $this->redirect('index.php?action=cart');
    }

    public function cart(): void {
        $cart = $_SESSION['cart'] ?? [];
        $total = $this->cartTotal($cart);
        require __DIR__ . '/../views/cart.php';
    }

    public function removeFromCart(): void {
        $id = (int)($_GET['id'] ?? 0);
        unset($_SESSION['cart'][$id]);
        $_SESSION['message'] = 'Đã xóa sản phẩm khỏi giỏ hàng.';
        $this->redirect('index.php?action=cart');
    }

    public function checkout(): void {
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            $_SESSION['message'] = 'Giỏ hàng đang trống.';
            $this->redirect('index.php?action=cart');
        }
        $total = $this->cartTotal($cart);
        require __DIR__ . '/../views/checkout.php';
    }

    public function placeOrder(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('index.php');
        $name = trim($_POST['customer_name'] ?? '');
        $cart = $_SESSION['cart'] ?? [];
        if ($name === '' || !$cart) {
            $_SESSION['message'] = 'Vui lòng nhập tên và kiểm tra giỏ hàng.';
            $this->redirect('index.php?action=checkout');
        }

        try {
            $total = $this->cartTotal($cart);
            $orderId = $this->orders->create($name, $total);
            $_SESSION['cart'] = [];
            $_SESSION['message'] = "Đặt hàng thành công! Mã đơn hàng: #{$orderId}.";
            $this->redirect('index.php?action=success');
        } catch (PDOException $e) {
            $_SESSION['message'] = 'Có lỗi khi lưu đơn hàng. Vui lòng thử lại.';
            $this->redirect('index.php?action=checkout');
        }
    }

    public function success(): void {
        require __DIR__ . '/../views/success.php';
    }

    private function cartTotal(array $cart): float {
        $total = 0;
        foreach ($cart as $item) $total += $item['price'] * $item['quantity'];
        return $total;
    }

    private function redirect(string $url): never {
        header("Location: {$url}");
        exit;
    }
}
