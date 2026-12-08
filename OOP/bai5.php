<?php
class Student {
    private string $name;
    private int $age;
    private string $gender;
}
public function __construct setName(string $name) {
    if ($name === "") {) {
        throw new InvalidArgumentException("Tên không được để trống.");
    }
    $this->name = $name;
}
public function setAge(int $age) {
    if ($age < 18 || $age > 30) {
        throw new InvalidArgumentException("Tuổi phải từ 18 đến 30.");
    }
    $this->age = $age;
}
public function setGender(string $gender) {
    $this->gender = $gender;
}
$Student = new Student();
$Student->setName("Nguyen Van A");
$Student->setAge(20);
$Student->setGender("Nam");
?>
        