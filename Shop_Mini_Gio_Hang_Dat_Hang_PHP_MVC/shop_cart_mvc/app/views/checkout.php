<?php require __DIR__ . '/layout/header.php'; ?>
<h2 class="mb-4">Thông tin đặt hàng</h2>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm"><div class="card-body">
            <form method="post" action="index.php?action=place-order">
                <label class="form-label fw-semibold">Tên khách hàng</label>
                <input class="form-control mb-3" type="text" name="customer_name"
                       maxlength="150" required placeholder="Nhập họ và tên">
                <button class="btn btn-success">Xác nhận đặt hàng</button>
                <a href="index.php?action=cart" class="btn btn-outline-secondary">Quay lại giỏ hàng</a>
            </form>
        </div></div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm"><div class="card-body">
            <h5>Tóm tắt đơn hàng</h5>
            <?php foreach ($cart as $item): ?>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><?= e($item['name']) ?> × <?= (int)$item['quantity'] ?></span>
                    <strong><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</strong>
                </div>
            <?php endforeach; ?>
            <div class="d-flex justify-content-between pt-3 fs-5">
                <strong>Tổng cộng</strong><strong class="text-danger"><?= number_format($total, 0, ',', '.') ?> đ</strong>
            </div>
        </div></div>
    </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
