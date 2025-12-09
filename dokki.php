<?php





// class Car {
//   public $color;
//   public $brand;

//   public function accelerate () {
//     echo 'the car is accelerating';
//   }
// }


// $carOne = new Car();
// $carOne->color = 'red';
// $carOne->brand = 'BMW';

// // echo $carOne->color . '<br>';
// // echo $carOne->brand;

// $carOne->accelerate();



// $number = 19;
// for($i = 1;$i<=$number;$i++) {
//   for($j = 1;$j<=$i;$j++) {
//     echo '*';
//   }
//   echo '<br>';
// }






// $one = 'abb';
// $two = 'edoc';

// $reveresed = '';
// for($i = strlen($one) - 1; $i>=0;$i--) {
//   $reveresed .= $one[$i];
// }

// echo $reveresed == $two ? 'True' : 'False';

// if($reveresed == $two) {
//   echo 'True';
// } else {
//   echo 'False';
// }




// class Dog {
//   public $name;
//   public $color;
//   public $age;

//   public function bark() {
//     echo 'the dog is barking';
//   }
  
//   public function play() {
    
//     echo 'the dog is playing';
//   }
//   public function sleep() {
//     echo 'the dog is sleeping';
//   }
// }

// $dogOne = new Dog();
// $dogTwo = new Dog();
// $dogThree = new Dog();




// trait AnimalOne {
//   public $color;
//   public $weight;
//   public $age;

//   public function play() {
//     echo 'the animal is playing';
//   }

//   public function sleep() {
//     echo 'the animal is sleeping';
//   }
// }

// trait AnimalTwo {
//   public function eat() {
//     echo 'the animal is eating';
//   }
// }

// class Dog {

//   use AnimalOne, AnimalTwo;
//   public function bark() {
//     echo 'the dog is barking';
//   }
// }

// class Cat {

//   use AnimalOne, AnimalTwo;
//   public function mew() {
//     echo 'the cat is mewing';
//   }
// }

// $dogOne = new Dog();


// class Dog {
//   private $color;

//   public function setColor($c) {
//     $this->color = $c;
//   }

//   public function getColor() {
//     return $this->color;
//   }

// }

// $dogOne = new Dog();


// $dogOne->setColor('red');
// echo 'the color of the dog is ' . $dogOne->getColor();  






// abstract class Animal {
//   abstract public function eat();
// }


// class Dog extends Animal {
//   public function eat() {
//     echo 'the dog is eating';
//   }
// }


// class Cat extends Animal {
//   public function eat() {
//     echo 'the cat is eating';
//   }
// }


// $dogOne = new Dog();
// $dogOne->eat();
// echo '<br>';
// $catOne = new Cat();
// $catOne->eat();



// abstract class Shape {
//   public $width;
//   public $height;

//   abstract public function area();
// }


// class Square extends Shape {
//   public function area() {
//     return $this->width * $this->height;
//   }
// }

// class Rectangle extends Shape {
//   public function area() {
//     return $this->width * $this->height;
//   }
// }

// define("PI", 3.14);

// class Circle extends Shape {
//   public $radius;

//   public function area() {
    // return PI * pow($this->radius, 2);
//   }
// }


// class Dog {
//   public static $counter = 0;
//   public function __construct() {
//     Dog::$counter++;
//   }
// }


// $dogOne = new Dog();
// echo Dog::$counter . '<br>';
// $dogTwo = new Dog();
// echo Dog::$counter . '<br>';





