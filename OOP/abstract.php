<?php
abstract class Animal {
    //phương thức abstract
    abstract public function makeSound();

    //phương thức thông thường
    public function eat() {
        echo "Animal is eating.\n";
    }
}
class Dog extends Animal {
    public function makeSound() {
        echo "Woof! Woof!\n";
    }
}
$dog = new Dog();
$dog->makeSound(); // Output: Woof! Woof!
$dog->eat(); // Output: Animal is eating.