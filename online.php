<?php



// echo
// print

// echo 'hello osama';
// print('hello osama');


// this is my comment

# this is my comment


/* 
  this is 
  my
  comment
*/

// 

  // string
  // int 20
  // float 10.5
  // boolean 

// $name = true;
// echo var_dump($name);
// 4
// first name
// last name
// age
// email

// hello [first name] [last name] your age is [age] and your email is [email]
// hello osama ramadan your age is 24 and your email is osama@gmail.com

// $firstName = 'osama';
// $age = 24;
// $email = 'osama@gmail.com';

// echo $firstName . '<br>';
// echo $age . '<br>';
// echo $email;


// data types
// var_dump

// operators
// git & github

//







// this is my comment
# this is my comment


/* 

*/


// $firstName = 'osama';
// string
// int
// float
// boolean

// + - * / % ++ -- += -= *= /= %=
// == === > < >= <= != !==
// && || !

// $counter = 5;
// $osama = 10;

// // $counter + 5;

// // $counter = $counter + $osama;

// // $counter += $osama;

// echo $counter; // 10



// echo 10 !== '10'; // true or false;

// !
// 0 => 1
// 1 => 0


// or ||
// 0 0 => 0
// 1 0 => 1
// 0 1 => 1
// 1 1 => 1


// and &&
// 0 0 => 0
// 1 0 => 0
// 0 1 => 0
// 1 1 => 1


// control flow
// version control



// if if else if else if
// switch
// ternary operator



// $age = 12;
// if($age >= 18) {
//   echo 'welcome';
// }



// >= 18 => welcome
// < 18 you can not access my application


// $age = 15;
// if($age >= 18) {
//   echo 'welcome';
// } else {
//   echo 'you can not access my application';
// }



// gender =>
// male => welcome mr
// female => welcome mrs



// $gender = 'female';
// if($gender == 'male' || $gender == 'female') {
//   echo 'welcome mr';
// } else {
//   echo 'welcome mrs';
// }


// gender => male and age >= 18 => welcome to my web app


// $gender = 'male';
// $age = 16;

// if($gender == 'male' && $age >= 18) {
//   echo 'welcome to my app';
// } else {
//   echo 'you can not access my app';
// }



// 20
// 15
// 10
// 5


// $country = 'egypt';
// $price = 100;
// if($country == 'egypt') {
//   $price -= 20;
// } elseif($country == 'syria') {
//   $price -= 15;
// } elseif($country == 'ksa') {
//   $price -= 10;
// } else {
//   $price -= 5;
// }



// egypt or syria => 20
// qatar or ksa => 15
// usa or canada => 10
// any other country => 5




// $country = 'egypt';
// $price = 100;
// if($country == 'egypt' || $country == 'syria') {
//   $price -= 20;
// } elseif($country == 'ksa' || $country == 'qatar') {
//   $price -= 15;
// } elseif($country == 'usa' || $country == 'canada') {
//   $price -= 10;
// } else {
//   $price -= 5;
// }

// echo 'the price of the product ' . $price;




// condition ? true : false;



// $gender = 'male';

// $gender == 'male' ? print('hello mr') : print('hello mrs');
// echo $gender == 'male' ? 'hello mr' : 'hello mrs';

// $gender = 'male';
// if($gender == 'male') {
//   echo 'hello mr';
// } else {
//   echo 'hello mrs';
// }


// $gender == 'male' ? print('hello mr') : print('hello mrs');



// egypt => 20
// syria => 15
// qatar => 10
// any other country => 5


// $country = 'egypt';
// $price = 100;
// switch($country) {
//   case 'egypt':
//     $price -= 20;
//   break;
//   case 'syria':
//     $price -= 15;
//   break;
//   case 'qatar':
//     $price -= 10;
//   break;
//   default:
//     $price -= 5;
// }

// echo 'the price of the product is ' . $price;


// control flow practice
// version control
// loops




// check if the weight of the watermelon % 2 
// echo YES
// echo NO



// $weight = 41;
// if($weight % 2 == 0) {
//   echo 'YES';
// } else {
//   echo 'NO';
// }


// wjmzbmr => 6 => CHAT WITH HER
// xiaodao => 5 =>  ORE HIM


// $counter = 101;
// while($counter <= 100) {
//   echo 'osama <br>';
//   $counter++;
// }

// for($counter = 1;$counter <= 100;$counter++) {
//   echo 'osama <br>';
// }


// 2 => 1:1000

// for($i = 1;$i<=1000;$i++)
//   if($i % 2 == 0)
//     echo $i . "<br>";


// for
// while
// do while


// $counter = 101;
// do {
//   echo 'osama <br>';
//   $counter++;
// }while($counter <= 100);
// $name = 'i love php and i am a php developer';
// // $name = 'osama';
// $names = ['osama', 'ali', 'mohamed', 'khalid', 'mahmoud']; 

// echo array_search('mahmoud', $names);

// if(in_array('omar', $names)) {
//   echo 'found';
// } else {
//   echo 'not found';
// }


// // echo $names[1];
// $newArray = explode(' ', $name);
// // print_r($newArray);
// for($i = 0;$i<sizeof($newArray);$i++) {
//   echo $newArray[$i] . '<br>';
// }


// $names = ['osama', 'ali', 'mohamed', 'khalid'];

// $strOne = implode(' ', $names);
// echo $strOne;

// $name = 'osama';
// array
// $newArray = str_split($name);
// sort($newArray);
// print_r($newArray);
// $newStr = implode('', $newArray);
// echo $newStr;




// $tmp = str_split($name);
// for($i = 0;$i<sizeof($tmp);$i++) {
//   echo $tmp[$i] . '<br>';
// }

// echo strlen($name);
// echo strtoupper($name);
// echo strtolower($name);
// echo strrev($name);
// echo substr($name, 1, 2);
// sA

// echo str_replace('php', 'javascript', $name);


// ADAAAA



// $gameRounds = 'ADAD';
// $anton = 0;
// $danik = 0;
// for($i = 0;$i<strlen($gameRounds);$i++) {
//   if($gameRounds[$i] == 'A')
//     $anton++;
//   else
//     $danik++;
// }


// echo $anton == $danik ? 'Friendship' : ($anton > $danik ? 'Anton' : 'Danik');

// $nums = [10, 5, 3, 7, 9, 4];

// for($i = 0;$i<count($nums);$i++) {
//   for($j = 0; $j < count($nums) - $i - 1;$j++) {
//     if($nums[$j] > $nums[$j + 1]) {
//       $tmp = $nums[$j];
//       $nums[$j] = $nums[$j + 1];
//       $nums[$j + 1]  = $tmp;
//     }
//   }
// }



// array
// built in function array
// function
// practice 
// version control


// $names = ['osama', 'ali', 'mohamed', 'mahmoud'];
// $nums = [7, 3, 22, 15, 50, 3, 22, 8];



// for($i = 0;$i<count($nums) ;$i++) {
//   echo $nums[$i] . '<br>';
// }
// $names = ['osama', 'ali', 'mohamed', 'mahmoud'];
// $newName = array_reverse($names);
// sort($names);
// shuffle($names);
// array_push($names, 'omar');
// array_pop($names);
// array_unshift($names, 'omar');
// array_shift($names);

// $i = 1;
// while($i <= 4) {  
//   array_pop($names);
//   $i++;
// }


// unset($names);
// $names = [];



// foreach($names as $name) {
//   echo $name . '<br>';
// }


// $odd = 0;
// $even = 0;
// for($i = 0;$i<count($nums);$i++) {
//   if($nums[$i] % 2 == 0) {
//     $even++;
//     echo 'even <br>';
//   } else {
//     $odd++;
//     echo 'odd <br>';
//   } 
// }

// echo 'even nums ' . $even . '<br>';
// echo 'odd nums ' . $odd . '<br>';













// $even = 0;
// $odd = 0;
// foreach($nums as $num) {
//   if($num % 2 == 0) {
//     echo 'even <br>';
//     $even++;
//   } else {
//     echo 'odd <br>';
//     $odd++;
//   }
// }

// echo 'even nums ' . $even . '<br>';
// echo 'odd nums ' . $odd . '<br>';

// odd
// even
// even
// odd
// even nums = 3
// odd nums = 4

// echo $names[count($names) - 1];
// print_r($names);

// for($i = 0; $i < count($names) ; $i++) {
//   echo $names[$i] . '<br>';
// }

// i = 4

// sizeof()
// count()

// echo sizeof($names);
// echo count($names);


// echo $names[2];


// $person = ['name' => 'osama', 'age' => 25, 'email' => 'osama@gmail.com'];
// echo $person['email'];


// function printHello() {
//   echo 'hello world';
// }
// printHello();


// hello []


// function printHello($name) {
//   echo 'hello ' . $name;
// }
// printHello();

// header('Location: test.php');

// ok => 200
// redirect => 300
// client side errors => 400
// server side errors => 500

// osama.com/admin


// function test($num1, $num2) {
//   echo $num1 + $num2;
// }


// test(10, 20);


// function test($name = 'guest') {
//   echo 'hello ' . $name;
// }

// test('osama');


// function test(...$nums) {
//   $result = 0;
//   foreach($nums as $num) {
//     $result += $num;
//   }

//   echo $result;
// }

// test(10, 20, 30, 40, 100, 400);



// function test($num1, $num2) {
//   return $num1 + $num2;
// }


// $result = test(10, 20);

// echo $result;



// bubble sort



// OOP
// mysql
// application API

