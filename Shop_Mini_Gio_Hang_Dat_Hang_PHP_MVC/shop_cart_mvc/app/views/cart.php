<?php require __DIR__ . '/layout/header.php'; ?>
<h2 class="mb-4">Giỏ hàng của bạn</h2>
<?php if (!$cart): ?>
    <div class="alert alert-warning">Giỏ hàng đang trống.</div>
    <a href="index.php" class="btn btn-success">Tiếp tục mua hàng</a>
<?php else: ?>
<div class="table-responsive">
<table class="table table-bordered table-hover align-middle bg-white">
    <thead class="table-success">
        <tr><th>Sản phẩm</th><th>Đơn giá</th><th style="width:120px">Số lượng</th><th>Thành tiền</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($cart as $item): ?>
        <tr>
            <td><?= e($item['name']) ?></td>
            <td><?= number_format($item['price'], 0, ',', '.') ?> đ</td>
            <td><?= (int)$item['quantity'] ?></td>
            <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</td>
            <td><a class="btn btn-outline-danger btn-sm"
                   href="index.php?action=remove&id=<?= (int)$item['id'] ?>"
                   onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">Xóa</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Tổng tiền</th>
        <th class="text-danger fs-5"><?= number_format($total, 0, ',', '.') ?> đ</th><th></th></tr></tfoot>
</table>
</div>
<div class="d-flex justify-content-between">
    <a href="index.php" class="btn btn-outline-secondary">← Tiếp tục mua hàng</a>
    <a href="index.php?action=checkout" class="btn btn-success">Tiến hành đặt hàng →</a>
</div>
<?php endif; ?>
<?php require __DIR__ . '/layout/footer.php'; ?>
