<?php

// $names = ['osama', 'ali', 'mohamed', 'omar', 'khalid'];

// function test($n) {
//   $newArray = [];
//   foreach($n as $element) {
//     $x = 'hello ' . $element;
//     array_push($newArray, $x);
//   }

//   return $newArray;
// }

// print_r(test($names));
// ['hello osama', 'hello ali', 'hello mohamed']

// array_push($names, 'omar');
// array_pop($names);

// array_unshift($names, 'omar');
// array_shift($names);
// shuffle($names);

// sort($names);
// $newArr = array_reverse($names);

// print_r($newArr);

// echo array_search('omar', $names);


// function printHello(){
//   echo 'hello world';
// }
// printHello();



// function printHello($name) {
//   echo 'hello ' . $name . '<br>';
// }

// printHello('osama');
// printHello('ali');


// function test($num1, $num2) {
//   echo $num1 + $num2;
// }

// test(10, 20);

// function test($name = 'guest') {
//   echo 'hello ' . $name;
// }

// test();



// function test(...$nums) {
//   $result = 0;
//   foreach($nums as $num) {
//     // $result += $num;
//     $result = $result + $num;
//   }

//   echo $result;
// }


// test(1, 10, 20, 30, 40, 50);




// function test(...$nums) {
//   $result = 0;
//   foreach($nums as $num) {
//     // $result += $num;
//     $result = $result + $num;
//   }

//   return $result;
//   echo 'after return';
// }


// $result = test(10, 20, 30, 40, 50);

// echo $result;


// $arr = [
//   [1, 0, 0],
//   [1, 0, 1],
//   [1, 1, 1]
// ];

// $result = 0;
// foreach($arr as $element) {
//   $counter = 0;
//   foreach($element as $x) {
//     if($x == 1)
//       $counter++;
//   }
//   if($counter >= 2) {
//     $result++;
//   }
// }

// echo $result;






// class Car {
//   public $color;
//   public $brand;

//   public function accelerate() {
//     echo 'the car is accelerating';
//   }
// }


// $carOne = new Car();


// $carOne->color = 'red';
// $carOne->brand = 'BMW';


// $carOne->accelerate();
// echo '<br>';

// echo 'the brand of the car is ' . $carOne->brand . '<br>';
// echo 'and the color is ' . $carOne->color;



// trait AnimalOne {
//   public $color;
//   public $name;
  
//   public function play() {
//     echo 'the dog is playing';
//   }
// }

// trait AnimalTwo {
//   public $weight;
//   public $age;
// }

// class Dog {

//   use AnimalOne, AnimalTwo;
  
//   public function bark () {
//     echo 'the dog is barking';
//   }
// }


// class Cat extends Animal {
  
//   use AnimalOne, AnimalTwo;
// }


// $dogOne = new Dog();
// $dogOne->


// class Dog {
//   private $name;

//   public function setName($n) {
//     $this->name = $n;
//   }

//   public function getName() {
//     return $this->name;
//   }
// }

// $dogOne = new Dog();

// $dogOne->setName('isco');

// echo $dogOne->getName();  


$word = 'abb';
$reveresed = 'abc';
$tmp = '';
for ($i = strlen($word) - 1; $i >= 0;$i--) {
  $tmp .= $word[$i];
}


  echo $tmp == $reveresed ? 'true' : 'false'; 

// if($tmp == $reveresed) {
//   echo 'True';
// } else {
//   echo 'False'
// }