
<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            "name" => "Áo dài truyền thống",
            "price" => 400000,
            "image" => "aodai1.jpg"
        ],
        [
            "name" => "Áo dài thêu hoa",
            "price" => 650000,
            "image" => "aodai2.jpg"
        ],
        [
            "name" => "Áo dài cách tân",
            "price" => 550000,
            "image" => "aodai3.jpg"
        ],
        [
            "name" => "Áo dài màu đỏ",
            "price" => 800000,
            "image" => "aodai4.jpg"
        ]
    ];
}

$products = $_SESSION['products'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>
    <style>
    .product-list {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: space-around;
    }
    .product {
        width: 22%;
        border: 1px solid #ccc;
        padding: 15px;
        text-align: center;
        box-sizing: border-box;
    }
    .product h3 {
        font-size: 25px;
        font-weight: bold;
    }
    .product img {
        width: 80%;
        height: 315px;
        object-fit: cover;
    }
    .product p {
    font-size: 20px;
    }
    </style>

</head>
<body>
<h2>Danh sách sản phẩm</h2>
<div class="product-list">
<?php
    if (isset($products)) {
    // Duyệt mảng bằng foreach
    foreach ($products as $index => $item) {
?>
<div class="product">
<h3>Sản phẩm <?php echo $index + 1; ?></h3>
<img src="<?php echo $item['image']; ?>" alt="Ảnh sản phẩm">
<p>Tên: <?php echo $item['name']; ?></p>
<p>Giá: <?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</p>
</div>
<?php
}
}
?>
</div>

</body>
</html>
