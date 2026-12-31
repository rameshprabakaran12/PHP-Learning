<?php

$students = [
"Arun" => 85,
"Kumar" => 92,
"Priya" => 28,
"Ravi" => 67,
"Divya" => 45
];

function total($students)
{
    $total = 0;
    foreach($students as $name => $mark)
        {
            $total+=$mark;
        }
         return $total;
}   

  function average($students)
  {
    $total = total($students);
    $count = count($students);
    return $total / $count;
  }
   $i=1;
  foreach($students as $name => $mark)
    {
        if($mark>=35)
            {
                $result = "pass";
            }
            else 
            {
                $result= "fail";
            }
       switch(true)
       {
            case ($mark>=90 && $mark<=100):
              $result = "grade A";
              break;

            case ($mark>=75 && $mark <= 89):
              $result = "grade B";
              break;
             
            case ($mark>= 60 && $mark<=74):
              $result = "grade C";
              break;
              
            case ($mark>= 35 && $mark<= 59):
              $result = "grade D";
              break;

            default:
                $result = "no grade";   
       }
        $i++;
     
        echo $i . "." . $name. "-". $mark ."-" . $result."\n" ;

    }

     echo "totalmark: " . total($students)."\n";
     echo "average: " . average($students);
  






?>