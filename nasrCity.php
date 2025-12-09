<?php




// trait AnimalOne {
//   public $color;
// }

// trait AnimalTwo {
//   public $name;
// }

// class Dog {
//   use AnimalOne, AnimalTwo;
// }

// class Cat {
//   use AnimalOne, AnimalTwo;
// }

// class Horse {
//   use AnimalOne, AnimalTwo;
// }

// $dogOne = new Dog();
// $catOne = new Cat();
// $horseOne = new Horse();


// class Dog {
//   public $color;
//   public function play() {
//     echo 'the dog is playing';
//   }
// }

// $dogOne = new Dog();
// $dogOne->color = 'red';
// echo $dogOne->color;


// abstract class Animal {
//   abstract public function eat();

//   abstract public function sleep();
// }

// class Dog extends Animal {
//   public function eat() {
//     echo 'the dog is eating';
//   }

//   public function sleep() {
//     echo 'the dog is sleeping';
//   }
// }

// class Cat extends Animal {
//   public function eat() {
//     echo 'the cat is eating';
//   }
//   public function sleep() {
//     echo 'the cat is sleeping';
//   }
// }


// $dogOne = new Dog();
// $catOne = new Cat();
// $dogOne->eat();
// echo '<br>';
// $catOne->eat();


// static
// constructor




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

interface PaymentMethod {
  public function pay($amount);
  public function validate();
}

abstract class User {
  private $name;
  public function setName($n) {
    $this->name = $n;
  }
  public function getName() {
    return $this->name;
  }

  abstract public function makePayment($amount, $method);
}

