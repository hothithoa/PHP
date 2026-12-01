<?php
    $chieuDai = "";
    $chieuRong = "";
    $dienTich = "";
    if(isset($_POST["chieu_dai"]) && isset($_POST["chieu_rong"])) {
        $chieuDai = $_POST["chieu_dai"];
        $chieuRong = $_POST["chieu_rong"];
    }
    if($chieuDai > 0 && $chieuRong > 0) {
        $dienTich = $chieuDai * $chieuRong;
    } else {
        $dienTich = "Dữ liệu không hợp lệ.";
    }
    switch(True) {
        case ($dienTich > 90):
            echo "Xuất sắc";
            break;
        case ($dienTich > 80):
            echo "Giỏi";
            break;
        case ($dienTich > 70):
            echo "Khá";
            break;
        case ($dienTich > 50):
            echo "Trung bình";
            break;
        default:
            echo "Yếu";
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="hcn.php" method="post">
        <label for="chieu_dai">Chiều dài:</label>
        <input type="number" name="chieu_dai" id="chieu_dai" required><br><br>

        <label for="chieu_rong">Chiều rộng:</label>
        <input type="number" name="chieu_rong" id="chieu_rong" required><br><br>

        <label for="dienTich">Diện tích:</label>
        <input type="number" name="dienTich" id="dienTich" value="<?php echo $dienTich; ?>" readonly><br><br>

        <input type="submit" value="Tính diện tích và chu vi">
    </form>
</body>
</html>