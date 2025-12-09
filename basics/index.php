<?php
echo "Hello, World!";
$name = "kaliza";
echo "my name is $name";
echo "My name is " . $name . " and i am good";

// variables and data types
$a = 10;
$b = 30;
echo $a + $b;

var_dump($name);

$ans='1000';//global variable

function sum($num1,$num2){
    $ans = $num1 + $num2;//local variable
    return $ans;
};

$result = sum(10,20);
echo "The sum is $result \n";

// 
function divide($num1,$num2){
    global $ans;
    $ans = $num1 / $num2;//local variable
    return $ans;
    
}

$newResult=divide(100,20);

echo "The division is $newResult \n";
// print("The global variable ans is $ans");

$marks = 55;
if ($marks >70 && $marks <100){
    echo "A";
} elseif ($marks >=50 && $marks <=70){
    echo "B";

} 
elseif ($marks <50){
    echo "C";

}
else {
    echo "You have failed";

} 

// for..each loop

$numbers = array(1,2,3,4,5);

foreach ($numbers as $index){
    echo "The number is $index \n";
}

// objects

$members = array("kaliza"=>"20","john"=>"25","doe"=>"30");

foreach($members as $index => $value){
    echo "The name is $index and age is $value \n";
}
?>