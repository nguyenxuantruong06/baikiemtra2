<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop Mini - Giỏ hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">SHOP MINI</a>
        <div class="ms-auto">
            <a class="btn btn-light btn-sm me-2" href="index.php">Sản phẩm</a>
            <a class="btn btn-warning btn-sm" href="index.php?action=cart">Giỏ hàng</a>
        </div>
    </div>
</nav>
<main class="container py-4">
<?php if ($message): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <?= e($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
