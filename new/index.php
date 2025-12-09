<?php
echo ("hello word \n");
print("hello\n");

$num1=30;
$num2=20;
echo("$num1+$num2 \n");


// cond



// $days=trim(fgets(STDIN));

if ($days==1){
    echo("monday");
}
else if ($days==2){
    echo("tuesday");
}
else if($days==3){
    echo("wednesday");
}
else{
    echo("invalid day");
}


// 
$sum=0;
$avg=0;
$i;
for($i=1;$i<=10;$i++){
    echo("number is $i\n");
    $sum+=$i;
}
    $avg=$sum/10;
echo ("sum= $sum\n");
echo ("avg= $avg\n");


$add=0;
$b=0;
$avrg=6;
do{
    echo("number is $b\n");
    $b++;
$add=$add+$b;

}
while($b<=10);
$avrg=$add/10;
echo("the sum is $add\n");
echo("avrg=$avrg\n");

$food = array("umuceri" , "inyama","amata");
foreach($food as $f) {
    echo ("the food is $f\n");
}
$total=0;
$avrage=9;
$marks =array(75,80,92,60,88);
foreach ($marks as $x){
    echo("the marks is $x");
    $total=$total+$x;
    $avrage=$total/9;
}
echo ("total is $total");
echo("the average is $avrage\n" );

// functions

function add($a,$b){
    return $a+$b;
}

print(add(2,5));

function divide($a,$b){
    return $a/$b;
}
echo(divide(30,10));


$numbers = array(1,2,3,4,5);

print($numbers[3]);

// change array elements

$numbers[3]=50;
print($numbers[3]);

// associative arrays

$person = array("name"=>"Obed", "age"=>50,"gender"=>"M");
foreach($person as $p){
    echo("Person is $p\n");
}

echo($person['age']);


// multidimensional array

$myTable =array(
    "row0"=>array("col0"=>30,
                  "col1"=>10,
                  "col2"=>20
),
    "row1"=>array("col0"=>40,
                  "col1"=>50,
                  "col2"=>60        
),

    "row2"=>array("col0"=>70,
                  "col1"=>80,
                  "col2"=>90    
)

);

$myStudents =array(
    "Kalisa"=>array("Cs"=>30,
                  "Phys"=>10,
                  "Math"=>20
),
    "Narasa"=>array("Cs"=>40,
                  "Phys"=>50,
                  "Math"=>60        
),

    "Mireille"=>array("Cs"=>70,
                  "Phys"=>80,
                  "Math"=>90    
)

);
// accessing
echo("marks of Mireiile\n");

echo($myStudents["Mireille"]["Cs"]);


for($rows=0;$rows<5;$rows++){
    for($cols=0;$cols<$rows;$cols++){
        echo("*");
    
    }
    echo("\n");

}
?>