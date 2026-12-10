<?php													
	class Animal {													
	public function sound() {													
	echo "Some generic animal sound\n";													
	}													
	}													
														
	class Dog extends Animal {													
	public function sound() {													
	echo "Gâu gâu \n <br>";													
	}													
}													
														
	class Cat extends Animal {													
	public function sound() {													
	echo "Meo meo \n";													
	}													
}													
														
	// Demo đa hình, lưu vào mảng thì show ra 1 lần, nếu không thì phải gọi từng đối tượng 1											
	$animals = [													
	new Dog(), 													
	new Cat()													
	];													
		//a là 1 đối tượng gọi là 1 cái hàm												
	foreach ($animals as $a) {													
	    $a->sound(); // Gọi cùng 1 phương thức, nhưng hành vi khác nhau													
	}													
	?>	