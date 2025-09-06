<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

echo "Hello <br>";
/*
An array is a variable that can store more than one variable at a time. There are two types of array in php
1. The indexed array: Here the elements are aranged based on their index
2. Associative array: Here the elements are arranged in a key/value pair
*/
// Indexed array 
$fruits = array("Apple","Banana","Cherry","Orange");
// Associative array
$students = array("name"=>"Peter Doe","Age"=>20,"email"=>"peterdoe@gmail.com");
var_dump($fruits);
// Creating an empty array
$food = [];
echo "<br>";

$food[0]="Rice";
$food[1]="Beans";
// Using array_push() method to add an additional element to the back of the array
array_push($food,"Yam");
$food[] = "Garri";
var_dump($food);
echo "<br>";
// Accessing the array elements of the indexed array using the index
echo "The first element of the fruit array is $fruits[0] <br>";
echo "$fruits[1] <br>";
// Accessing the elements of the associative array using the keys
echo $students["name"] ." <br>";
echo $students["email"] ." <br>";
echo $students["Age"] ." <br>";
// Addding an additional element to the associative array
$students["address"] = "Gwarinpa, Abuja";
$students +=["Nationality"=>"Nigeria","FavColor"=>"red"];
echo $students["FavColor"] ." <br>";
var_dump($students);
// Using array_shift() method to add an index to the front of the indexed array
array_unshift($fruits,"Kiwi");
echo "<br>";
var_dump($fruits);
echo "<br>";
// pop() and push() works at the end of the array while shift() and unshidt() works in front. LIFO and FIFO
// Removing from the back of the array using the array_pop()
array_pop($fruits);
echo "<br>";
var_dump($fruits);
// Removing from the front of the array using the array_shift()
array_shift($fruits);
echo "<br>";
var_dump($fruits);
// Removing an element using the array_splice() method. 
/*
The array_splice() expects 3 arguments.
1. The name of the array
2. The start index
3. The number of elements to be removed
*/
array_splice($fruits,2,1);
echo "<br>";
var_dump($fruits);
// Removing an element from an indexed array using the unset() method
unset($food[2]);
echo "<br>";
var_dump($food);
echo "<br>";
echo count($food);
// Removing an element from an associative array using the unset() method
unset($students["FavColor"],$students["address"]);
echo "<br>";
var_dump($students);
// Arrays can be of any data type
function greet(){
    echo "Good afternoon from here";
}
// array_push($food,greet);
echo "<br>";
var_dump($food);
echo greet();
// Updating the elements of both indexed and asscoiative arrays
$food[0] = "Tea";
$students["Age"] = 22;
echo "<br>";
var_dump($food);
echo "<br>";
var_dump($students);
echo "<br>";
// Looping through the array both indexed and associative
foreach($food as $a){
    echo "$a <br>";
}
foreach($students as $x=>$y){
    echo "$x : $y <br>";
}
/*
sorting the arrays both indexed and associative array either in ascending or descending order
1. sort(): sorts the indexed array in ascending order
2. asort(): sorts the asscoiative array in ascending order according to the values
3. rsort(): sorts the indexed array in descending order
4. ksort(): sorts the associative array in ascending order according to the keys
5. krsort(): sorts the associative array in descending order according to the keys
6. arsort(): sorts the associative array in descending order according the values
*/
// sort(): sorts the indexed array in ascending order
sort($food);
echo "<br>";
var_dump($food);
$num  = array(5,6,4,9,2,0);
sort($num);
echo "<br>";
var_dump($num);
//rsort(): sorts the indexed array in descending order
rsort($num);
echo "<br>";
var_dump($num);
// asort(): sorts the asscoiative array in ascending order according to the values
asort($students);
echo "<br>";
var_dump($students);
// ksort(): sorts the associative array in ascending order according to the keys
ksort($students);
echo "<br>";
var_dump($students);
//arsort(): sorts the associative array in descending order according the values
arsort($students);
echo "<br>";
var_dump($students);
// krsort(): sorts the associative array in descending order according to the keys
krsort($students);
echo "<br>";
var_dump($students);
echo "<br>";
// Multidimensional array or array of arrays
$members = array(
    array("Uche","Ade","Emeka"),
    array("uche@gmail.com","ade@gmail.com","emeka@gmail.com"),
    array(30,45,50)
);
// Accessing the multi array elements
var_dump($members[0][0]);
echo "<br>";
var_dump($members[1][1]);
echo "<br>";
var_dump($members[2][0]);
echo "<br>";
// Looping through the elements of the multidimensional array using the for loop
for($i=0;$i<count($members);$i++){
//   echo  var_dump($members[$i]) ."<br>";
    for($j=0;$j<count($members[$i]); $j++){
        echo $members[$i][$j] . "<br>";
    }
}

$newNum = array("Apple","Banana","Cherry","Orange","Kiwi");
/*
for(initialization;condition;increment/decrement){
// loop body
}
$newNum[0]
$newNum[1]
$newNum[2]
*/
for($i = 0; $i<count($newNum);$i++){
  echo  "$newNum[$i] <br>";
}
echo "<hr>";
// Looping from the back of the array
for($i=count($newNum)-1;$i>=0;$i--){
    echo  "$newNum[$i] <br>";
}
// Array of arrays
$members = array(
    array("Uche","Ade","Emeka"),
    array("uche@gmail.com","ade@gmail.com","emeka@gmail.com"),
    array(30,45,50)
);
echo "<hr>";
for($i=0;$i<count($members);$i++){
//   echo  var_dump($members[$i])."<br>";

    for($j = 0; $j<count($members[$i]);$j++){
    //   echo  var_dump($members[$i][$j])." <br>";
        print_r($members[$i][$j])."<br>";
    }
}
?>
</body>
</html>