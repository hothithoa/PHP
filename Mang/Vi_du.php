<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ví dụ về mảng trong PHP</title>
    <style>
        
    </style>
</head>
<body>
    <?php
    $colors = array("red", "green", "blue");
    foreach ($colors as $color) {
        echo "<span style='color: $color;'>$color</span><br>";
    }
    foreach ($colors as $key => $value) {
        echo "<span style='color: $value;'>$value</span><br>"; //In ra tất cả các giá trị của mảng
    }
    $couse = array(
        'FRONTEND' => array(
            'title' => 'Khóa học lập trình Frontend online',
            'fee' => 12000000
        ),
        'PHP-MYSQL' => array(
            'title' => 'Khóa học lập trình Backend online',
            'fee' => 16800000
        )
    );
    foreach ($couse as $y => $v) {
        echo "("$y")<br>";
        echo "{$v['title']}"<br/>";
        echo "{$v['fee']}"<br/>";
    }
    ?>
    
</body>
</html>