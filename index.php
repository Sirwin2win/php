<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Application</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <?php
    /*
PHP is a recursive name for hypertext preprocessor
Scripting language
also a compiled language
let, const , var php $name = 'John Doe';
Declaring variables in php uses dolar sign
$name = 'John Doe';
Comments in php
single line comment ; //, #

Variable Names
1. Camel case: $firstName = 'Peter'
2. Pascal Case: $FirstNAme = 'Mary'
3. Snake Case: $first_name = 'Jane'
    */
#multiple line comment; /* comment */
$x = 5;
$y = 6;
echo $x+$y;
echo "<h1 style='color:red'>Hello PHP</h1>";
$arr = ["Apple","Orange","Banana"];
var_dump($x);
echo '<br>';
var_dump($arr);
echo '<br>';
$name = "Peter Doe";
echo $name;
echo '<br>';
var_dump($name);
?>
    <h1>Hello World!</h1>
    <?php
echo 'Hello World!';
// Operators in PHP
/*
Operators are used to carry operations on variables. There are different types operator
1. Arithmetic operators
2. Assignment Operators
3. Comparison Operators
4. Logical Operators
*/
// Arithmetic Operators -,+,*,/,%,**
$num1 = 3;
$num2 = 5;
$num3 = 8;
$result = $num2-$num1;
$result1 = $num1+$num2;
$result2 = $num1*$num2;
$result3 = $num2%$num1;
$result4 = $num2**2;
echo '<br>';
echo $result;
echo '<br>';
echo $result1;
echo '<br>';
echo $result2;
echo '<br>';
echo $result3;
echo '<br>';
echo $result4;
// Assignment Operators =,-=,+=,*=,/=,%=,**=
$a = 3;
$b = 4;
$c = 5;
echo '<br>';
echo $a-=2;// $a = $a-2
echo '<br>';
echo $b+=3; // $b = $b+3
echo '<br>';
echo $c*=5; // $c = $c * 5
echo '<br>';
echo $c%=2; // $c = $c % 2
echo '<br>';
// Comparison Operators ==;===;!=;<>;<;>;<=;>=
$a = 4;
// $x = int($a);
$b = 6;
$c = 7;
if($a===4){
    echo "Yes";
}else{
    echo 'No';
}
echo '<br>';
// != Not equal to
if($a!=$b){
    echo "Yes";
}else{
    echo 'No';
}
echo '<br>';
// <> Not equal to
if($a<>$b){
    echo "Yes";
}else{
    echo 'No';
}
echo '<br>';
$msg = "7 is greater than 6";
if($c >= $b){
    echo $msg;
}
// Logical Operators ||, &&
echo '<br>';
$age = 17;
$x = 65;
if($age<$x || $age==$x){
    echo "You're right";
}
echo '<br>';
if($age<$x && $age!=$x){
    echo "You're right";
}else{
    echo "You're wrong";
}
// Conditional Statement
/*
1. if
2. elseif
3. else
4. shorthand if...else
5. switch()
*/
echo '<br>';
if($age<18){
    echo "You're a child";
}elseif($age<65){
    echo "You're a civil servant";
}else{
    echo "You're retired";
}
echo '<br>';
$age = 21;
/*
syntax for the shorthand if...else in php
condition?true:false
*/
$y = ($age<20)? "You're a teenager":"You're an adult";
echo $y;
echo '<br>';
// switch statement or wsitch case
/*
$a = 6;
*/
$age = 71;
switch($age){
    case 20:
        echo "You're 20";
        break;
    case 30:
        echo "You're 30";
        break;
    case 40:
          echo "You're 40";
        break;
    case 70:
         echo "You're 70";
        break;
        default:
        echo "You're none of the above";
}
// constants in php
/*
Constants are used to define values we do not want to be change in our program.
we can use const or define() method to initialize a constant. PHP constants are usually
in capital letters 
The define() method is used to define a global constant, while const is used to instantiate 
a block scoped constant
*/
echo '<br>';
define("GREETING","Good morning Sir");
// echo GREETING;

function greet(){
    // const res = "Today is bright";
    // echo res;
    echo GREETING;
}
greet();
echo '<br>';
const res = "Hello";
echo res;

?>
<!-- <script>
    var age = 15
    if(age==15){
        console.log("")
    }
const area = function(l,w){
    let res = l*w
console.log()
}
console.lg(square())
<script> -->
    <?php require 'footer.php'; ?>
</body>
</html>