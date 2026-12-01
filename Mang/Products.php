
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm bán chạy</title>

    <style>
        .product-list {
            display: flex;
            gap: 20px;
        }

        .product {
            width: 150px;
            border: 1px solid #ddd;
            padding: 5px;
            text-align: center;
        }

        .product img {
            width: 150px;
            height: 220px;
            object-fit: cover;
        }

        .product p {
            margin: 5px;
        }

        .price {
            font-size: 12px;
        }
    </style>
</head>

<body>

<h3>Sản phẩm bán chạy</h3>

<?php
$product = array(
    'sp1' => array(
        'name' => 'Áo dài thêu họa tiết',
        'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ86x-QINlLAzDJBJ46egFQWi6Z6uEhasQBvvmESSCAag&s=10',
        'price' => 122000
    ),

    'sp2' => array(
        'name' => 'Áo dài truyền thống',
        'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTyuY2TcaZ32SeLmjuMJ7ngO_tpMS7o3LesHLGTtfXqmQ&s=10',
        'price' => 400000
    ),

    'sp3' => array(
        'name' => 'Áo dài',
        'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSOWbVTX5uz6gt8qtV6ORe1eQh-BXM1JmjWEopKYt_Fg&s=10',
        'price' => 350000
    ),

    'sp4' => array(
        'name' => 'Áo dài hiện đại',
        'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0RN2PNyVJkZBANuIAXG1CRosRJF5r5vnvXLXXaO4BBQ&s=10',
        'price' => 564000
    )
);
?>

<div class="product-list">

    <?php
    foreach ($product as $key => $value) {
    ?>

        <div class="product">

            <img src="<?php echo $value['image']; ?>" alt="Áo dài">

            <p><?php echo $value['name']; ?></p>

            <p class="price">
                <?php echo $value['price']; ?>đ
            </p>

            <button>🛒</button>

        </div>

    <?php
    }
    ?>

</div>

</body>
</html>
