//giao diện form nhập;
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Các phương thức thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-success mb-4">
            Phương thức thanh toán
        </h2>
        <form action="result.php" method="post">
            <div class="mb-3">
                <label for="amount" class="form-label">Số tiền:</label>
                <input type="number" class="form-control" id="amount" name="amount" min="0.01" step="0.01" required> 
            </div>
            <div class="mb-3">
                <label for="paymentMethod" class="form-label">Phương thức thanh toán:</label>
                <select class="form-select" id="paymentMethod" name="paymentMethod" required>
                    <option value="">Chọn phương thức</option>
                    <option value="visa">Visa</option>
                    <option value="momo">Momo</option>
                    <option value="paypal">Paypal</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Thanh toán</button>
        </form>
    </div>
</body>
</html>