<?php 
interface Teinterface {
    public function method1(); // Tất cả hình đều phải có hàm area()
    public function method2($thamso); // Tất cả hình đều phải có hàm area()
}
class Myclass implements Teinterface {
    public function method1() {
        echo "Thuc hien method1";
    }

    public function method2($thamso) {
        echo "Thuc hien method2 voi tham so: $thamso";
    }
}