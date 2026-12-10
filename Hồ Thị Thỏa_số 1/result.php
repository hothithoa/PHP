<?php
require_once __DIR__ . '/payment.php';

$ketqua = '';
$loi = ''; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $loi = 'Vui lòng nhập thông tin thanh toán từ trang trước.';
} else {
    $amount = filter_var($_POST['amount'] ?? '', FILTER_VALIDATE_FLOAT);
    $paymentMethod = $_POST['paymentMethod'] ?? '';

    if ($amount === false || $amount <= 0) {
        $loi = 'Số tiền phải là số lớn hơn 0.';
    } else {
        switch ($paymentMethod) {
            case 'visa':
                $payment = new VisaPayment();
                break;
            case 'momo':
                $payment = new MomoPayment();
                break;
            case 'paypal':
                $payment = new PaypalPayment();
                break;
            default:
                $payment = null;
        }

        if ($payment === null) {
            $loi = 'Vui lòng chọn phương thức thanh toán hợp lệ.';
        } else {
            $ketqua = $payment->pay((float) $amount);
        }
    }
}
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
    <main class="container mt-5">
        <h2 class="text-center text-info mb-4">Kết quả thanh toán</h2>
        <?php if ($ketqua !== ''): ?>
            <p class="alert alert-success"><?= $ketqua ?></p>
        <?php else: ?>
            <p class="alert alert-danger" role="alert"><?= $loi ?></p>
        <?php endif; ?>
        <a href="index.php" class="btn btn-secondary">Nhập lại</a>
    </main>
</body>
</html>
