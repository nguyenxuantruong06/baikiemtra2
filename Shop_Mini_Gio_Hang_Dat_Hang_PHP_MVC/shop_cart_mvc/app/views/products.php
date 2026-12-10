<?php require __DIR__ . '/layout/header.php'; ?>
<div class="p-4 mb-4 rounded-4 hero text-white">
    <h1 class="fw-bold">Cửa hàng mini</h1>
    <p class="mb-0">Chọn sản phẩm yêu thích và thêm vào giỏ hàng.</p>
</div>
<h3 class="mb-3">Danh sách sản phẩm</h3>
<div class="row g-4">
<?php foreach ($products as $product): ?>
    <div class="col-md-4">
        <div class="card product-card h-100 shadow-sm">
            <div class="product-icon">🛍️</div>
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?= e($product['name']) ?></h5>
                <p class="text-success fw-bold fs-5 mb-1"><?= number_format((float)$product['price'], 0, ',', '.') ?> đ</p>
                <p class="text-muted">Còn <?= (int)$product['quantity'] ?> sản phẩm</p>
                <form method="post" action="index.php?action=add" class="mt-auto d-flex gap-2">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <input class="form-control" type="number" name="quantity" min="1"
                           max="<?= (int)$product['quantity'] ?>" value="1" style="max-width:90px"
                           <?= (int)$product['quantity'] < 1 ? 'disabled' : '' ?>>
                    <button class="btn btn-success flex-grow-1" <?= (int)$product['quantity'] < 1 ? 'disabled' : '' ?>>
                        Thêm vào giỏ
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
