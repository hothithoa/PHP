<?php													
	interface Shape {													
	    public function area(); // Tất cả hình đều phải có hàm area()													
	}													
														
	class Rectangle implements Shape {													
	private $width;													
	private $height;													
														
	public function __construct($width, $height) {													
	$this->width = $width;													
	$this->height = $height;													
	}													
														
	public function area() {													
	        return $this->width * $this->height;													
	}													
	}													
														
	class Circle implements Shape {													
	private $radius;													
														
	public function __construct($radius) {													
	$this->radius = $radius;													
	}													
														
	public function area() {													
	        return pi() * pow($this->radius, 2);													
	}													
	}													
														
	// Demo đa hình													
	$shapes = [													
	new Rectangle(4, 5), 													
	new Circle(3)													
	];
    foreach ($shapes as $shape) {													
	echo "Diện tích: " . $shape->area() . "<br>";													
	}													
	?>													
														
	// Demo đa hình													
	$shapes = [													
	new Rectangle(4, 5), 													
	new Circle(3)													
	];													
														
	foreach ($shapes as $shape) {													
	echo "Diện tích: " . $shape->area() . "<br>";													
	}													
?>	