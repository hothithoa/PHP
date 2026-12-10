//định nghĩa class Student, xử lý để hiển thị thông tin sinh viên
//khai báo class Student, có 2 thuộc tính name và age, có phương thức showInfo() để hiển thị thông tin sinh viên
<?php
class Student {
    public $name;
    public $age;

    // Hàm khởi tạo: chạy ngay khi new đối tượng
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    // Phương thức hiển thị thông tin
    public function showInfo(): void {
        echo "<div class='card p-3 shadow-sm'>";
        echo "<h5 class='text-primary'> Thông tin sinh viên</h5>";
        echo "<p><b>Tên:</b> {$this->name}</p>";
        echo "<p><b>Tuổi:</b> {$this->age}</p>";
        echo "</div>";
    }
}
?>
