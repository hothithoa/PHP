<?php
class Xe{
    public $mau;
    public $tocdo;
    public function__construct($mau, $tocdo){
        $this -> mau =$mau;
        $this ->tocdo =$tocdo;
    }
    public function chay(){
        echo "Xe mau: ".$this ->mau." chay voi toc do: ".$this ->tocdo; 
    }
}
$xe1 = new Xe("do", 100);
$xe1 -> chay();