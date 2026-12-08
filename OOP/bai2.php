
<?php
class Student {
    public function __construct(
        public string $id,
        public string $name,
        public int $age
    ) {
        if ($age < 0) {
            throw new InvalidArgumentException("Age invalid.");
        }
    }
}

// Tạo đối tượng thứ nhất
$Student = new Student("PH001", "Nguyen Van A", 20);

// Tạo đối tượng thứ hai
$Student2 = new Student("PH002", "Nguyen Van B", 22);

// Hiển thị sinh viên 1
echo "Student ID: " . $Student->id . "<br>";
echo "Student Name: " . $Student->name . "<br>";
echo "Student Age: " . $Student->age . "<br>";

echo "<hr>";

// Hiển thị sinh viên 2
echo "Student ID: " . $Student2->id . "<br>";
echo "Student Name: " . $Student2->name . "<br>";
echo "Student Age: " . $Student2->age . "<br>";
?>
