<?php
    $arr =array("Nam", "Hoa", "Cương", "Lan", "Hùng", "Hải", "Hạnh", "Huyền");
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tukhoa = $_POST["tukhoa"];
        $ketqua = false;
        foreach ($arr as $value) {
            if (in_array(needle: $tukhoa,haystack: $arr)) {
                echo "Tìm thấy từ khóa: " . $tukhoa;
                $ketqua = true;
                break;
            }
        }
        if (!$ketqua) {
            echo "Tìm thấy từ khóa: " . $tukhoa;
        }
    }