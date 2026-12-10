<?php
require_once __DIR__ . '/payment.php';
$amount = $_POST['amount'] ?? 0;
$paymentMethod = $_POST['paymentMethod'] ?? '';

$payments = [
    'visa' => new VisaPayment(),
    'momo' => new MomoPayment(),
    'paypal' => new PaypalPayment(),
];


?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-success mb-4">
            Kết quả thanh toán
        </h2>
        <?php $payments[$paymentMethod]->pay($amount); ?>
        <div class="mt-3">
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </div>

    </div>
</body>
</html>
