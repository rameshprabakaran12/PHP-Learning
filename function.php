<?php


// function text () {
//     echo "Hello function";
// }

// text();






// function welcomemessage ()
// {
//   echo "Welcome to PHP learning <br>" ;
// }
  

// welcomemessage();

// welcomemessage();

// welcomemessage();





// function addition($a,$b)
// {
//     echo $a/$b;
// }
//   addition (10,20);



// $name = readline("Enter your name: ");

// function saycall($name)
// {
//     echo "hello" . $name;
// }
// saycall($name);




  // function  disply ($name,$age){
  //   echo "student name: " . $name.PHP_EOL;
  //   echo "age:  " . $age.PHP_EOL;  
  // }
  //   disply("arun", 20);
  //   disply("kumar", 21);




// function sum($a,$b){
//     return  $a + $b;
// }
// $result = sum(10,20);
// echo $result;


// function sum($a,$b,$c){
//     return $a + $b + $c;
// }
//   $totalmarks = sum(80,75,90);
// echo "totalmarks: " .$totalmarks;



// function studentinfo($name = "unknown " , $department = "cse")
// {
//   echo "studentname: " .  $name. PHP_EOL;
//   ECHO "department: "  . $department . PHP_EOL;
// }
//  studentinfo("arun" , "IT");
//  studentinfo();



// function addition($a,$b)
// {
//   return $a+$b;
// }
//  $sum = addition(10,20);
//  echo $sum;



function totalmarks(...$numbers){

$total = 0; 
foreach($numbers as $number){

   $total = $total+$number;
   
}
    return $total;
}

echo totalmarks(100,100,45).PHP_EOL;
echo totalmarks(200,200,50);



// $numbers = function($num1 ,$num2){
  
// echo $num1 * $num2;

// };
// echo $numbers(4,5);



?>