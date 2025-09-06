<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Array | Functions</title>
</head>
<body>
    <h1>Hello World!</h1>
    <?php
/*
console.log(name+' ashkhj')
Arrays in PHP
1. for loop
2. while loop
3. do while loop
4. foreach loop

initialzation
while(condition){
    // output
increment
}
*/
// Looping through numbers: syntax for(initialization;condition;increment){body}
$fruits = array("Apple","Banana","Cherry","Orange");
$num = count($fruits);
for($i=0;$i<$num;$i++){
    echo "$i : $fruits[$i] <br>";
}
for($x=0;$x<20;$x++){
    echo $x."<br>";
}
// while loop
$y = 0;
while($y<count($fruits)){
    echo "$y $fruits[$y] <br>";
    $y++;
}
// using while loop to loop through a number
$a = 0;
while($a<20){
    echo "$a <br>";
    $a++;
}
// do while loop
$food = ["Rice","Beans","Garri","Yam"];
$t = 0;
do{
    echo $food[$t]. '<br>';
    $t++;
}while($t<count($food));
// Example
$p = 0;
do{
    echo $p.'<br>';
    $p++;
}while($p<8);
// foreach loop
$sutdents = ["Uche","Ike","Ibe","Onyi"];
foreach($sutdents as $x){
    echo "$x <br>";
}
$scores = array("Ade"=>"35","Ola"=>"90","Emeka"=>"95");
foreach($scores as $b=>$c){
    echo "$b : $c <br>";
}
?>
</body>
</html>