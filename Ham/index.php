
<?php
$year = $_POST["year"] ?? "";
$diem1 = $_POST["diem1"] ?? "";
$diem2 = $_POST["diem2"] ?? "";

$errYear = "";
$errDiem1 = "";
$errDiem2 = "";

$diemTB = "";
$hocLuc = "";

// Kiểm tra khi gửi Form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate năm học
    if ($year == "") {
        $errYear = "Vui lòng chọn năm học!";
    } elseif (!in_array($year, ["1", "2"], true)) {
        $errYear = "Năm học không hợp lệ!";
    }

    // Validate điểm học kỳ 1
    if ($diem1 == "") {
        $errDiem1 = "Vui lòng nhập điểm học kỳ 1!";
    } elseif (!is_numeric($diem1)) {
        $errDiem1 = "Điểm phải là số!";
    } elseif ($diem1 < 0 || $diem1 > 10) {
        $errDiem1 = "Điểm phải từ 0 đến 10!";
    }

    // Validate điểm học kỳ 2
    if ($diem2 == "") {
        $errDiem2 = "Vui lòng nhập điểm học kỳ 2!";
    } elseif (!is_numeric($diem2)) {
        $errDiem2 = "Điểm phải là số!";
    } elseif ($diem2 < 0 || $diem2 > 10) {
        $errDiem2 = "Điểm phải từ 0 đến 10!";
    }

    // Nếu dữ liệu hợp lệ
    if ($errYear == "" && $errDiem1 == "" && $errDiem2 == "") {

        // Tính điểm trung bình
        $diemTB = ($diem1 + $diem2) / 2;

        // Phân loại học lực bằng switch case
        switch (true) {

            case ($diemTB >= 8):
                $hocLuc = "Giỏi";
                break;

            case ($diemTB >= 6.5):
                $hocLuc = "Khá";
                break;

            case ($diemTB >= 5):
                $hocLuc = "Trung bình";
                break;

            case ($diemTB >= 3.5):
                $hocLuc = "Yếu";
                break;

            default:
                $hocLuc = "Kém";
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chương trình xét học lực</title>
</head>

<body>

    <h1>CHƯƠNG TRÌNH XÉT HỌC LỰC</h1>

    <form method="POST" action="">

        Chọn năm học:
        <select name="year">
            <option value="">-- Chọn năm --</option>

            <option value="1"
                <?= $year == "1" ? "selected" : "" ?>>
                Năm 1
            </option>

            <option value="2"
                <?= $year == "2" ? "selected" : "" ?>>
                Năm 2
            </option>
        </select>

        <p style="color: blue;">
            <?= $errYear ?>
        </p>

        Điểm học kỳ 1:
        <input type="number" name="diem1"
            min="0" max="10" step="any"
            value="<?= htmlspecialchars($diem1) ?>">

        <p style="color: red;">
            <?= $errDiem1 ?>
        </p>

        Điểm học kỳ 2:
        <input type="number" name="diem2"
            min="0" max="10" step="any"
            value="<?= htmlspecialchars($diem2) ?>">

        <p style="color: red;">
            <?= $errDiem2 ?>
        </p>

        <br>

        <button type="submit">Xét học lực</button>
        <button type="reset">Làm lại</button>

    </form>

    <?php if ($hocLuc != "") { ?>

        <h3>KẾT QUẢ XÉT HỌC LỰC</h3>

        <p>Điểm trung bình: <?= round($diemTB, 2) ?></p>

        <p>Học lực: <?= $hocLuc ?></p>

    <?php } ?>

</body>
</html>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chương trình xét học lực</title>
</head>

<body>

    <h1>CHƯƠNG TRÌNH XÉT HỌC LỰC</h1>

    <form method="POST" action="">

        <!-- Chọn năm học -->
        Chọn năm học:
        <select name="year">
            <option value="">-- Chọn năm --</option>

            <option value="1"
                <?= $year == "1" ? "selected" : "" ?>>
                Năm 1
            </option>

            <option value="2"
                <?= $year == "2" ? "selected" : "" ?>>
                Năm 2
            </option>
        </select>

        <p style="color: blue;">
            <?= $errYear ?>
        </p>

        <!-- Điểm học kỳ 1 -->
        Điểm học kỳ 1:
        <input type="number"
            name="diem1"
            min="0"
            max="10"
            step="any"
            value="<?= htmlspecialchars($diem1) ?>">

        <p style="color: red;">
            <?= $errDiem1 ?>
        </p>

        <!-- Điểm học kỳ 2 -->
        Điểm học kỳ 2:
        <input type="number"
            name="diem2"
            min="0"
            max="10"
            step="any"
            value="<?= htmlspecialchars($diem2) ?>">

        <p style="color: red;">
            <?= $errDiem2 ?>
        </p>

        <br>

        <button type="submit" name="submit">
            Xét học lực
        </button>

        <button type="reset">
            Làm lại
        </button>

    </form>

    <!-- Hiển thị kết quả -->
    <?php if ($hocLuc != "") { ?>

        <h3>KẾT QUẢ XÉT HỌC LỰC</h3>

        <p>Điểm trung bình: <?= round($diemTB, 2) ?></p>

        <p>Học lực: <?= $hocLuc ?></p>

    <?php } ?>

</body>
</html>
