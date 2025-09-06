<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Functions</title>
</head>
<body>
    <h1>Hello Functions</h1>
    <?php
/*
Function is a block of code that does a particular thing. We first define the function,
then we call the function whenever we need it. It helps us to avoid repeatations in our
program. It helps to obey the DRY(Don't Repeat Yourself) rule
*/
// PHP function definition starts with function keyword, followed by the name of the fn
function greet(){
    echo "Good day, Sir <br>";
}
// calling the function
greet();
// PHP Function definition using a parameter
function square($n){
    echo "$n**2 <br>";
}
// Calling the function with an arguement
square(10);
// quardratic equation using formula
function quard($a,$b,$c){
$rut = (($b**2)-(4*$a*$c))**0.5;
$base = 2*$a;
$x1 = (-$b+$rut)/$base;
$x2 = (-$b-$rut)/$base;
echo "$x1, $x2 <br>";
}
quard(2,3,-2);
quard(1,6,-7);
// A function with a variable number of parameters
function val(...$h){
    $sum = 0;
    for($i = 0;$i<count($h);$i++){
        $sum +=$h[$i];
    }
    return "$sum <br>";
}
echo val(2,3,4,5,6,5,6,7,8,9);
// A function with a default parameter in PHP
function city($j='Gwarinpa'){
    return "You live in $j <br>";
}
echo city("Lugbe");
echo city();
echo city("Kubwa");
// Recursive function e.g factorial function
function fact($m){
    if($m<=0){
        return 1;
    }else{
        return $m*fact($m-1);
    }
}
echo fact(3);
echo '<br>';
// Checking if a  number is even or odd
function checking($n){
    if($n%2==0){
        echo "$n is an even number <br>";
    }else{
        echo "$n is not an even number <br>";
    }
}
checking(6);
?>
</body>
</html>