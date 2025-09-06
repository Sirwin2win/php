<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php include 'header.php'; ?>
    <?php
   
/*
Strings; Casting; Global variable
1. getting the length of strings = strlen()
2. modify strings = strtoupper() strtolower()
3. trim the string using trim() i.e to remove white space
4. convert to array using explode()
5. revserse the string using the strrev()
6. Slice the string using substr()
*/

$hola = "Hello World!";
echo $hola;
echo "<br>";
echo strlen($hola);
echo "<br>";
for($i=0;$i<strlen($hola);$i++){
    echo "$hola[$i] <br>";
}
// modicfying strings
echo strtoupper($hola);
echo "<br>";
echo strtolower($hola);
echo "<br>";
echo strtolower($hola);
echo "<br>";
echo trim($hola);
$myHola = explode(" ",$hola);
echo "<br>";
var_dump($myHola);
echo "<br>";
echo $myHola[0];
echo "<br>";
echo $myHola[1];
// reverse
$revHola = strrev($hola);
echo "<br>";
echo $revHola;
// Slicing the string
echo "<br>";
echo substr($hola,6); // This returns from index 6 to the end of the string
echo "<br>";
echo substr($hola, 6,5); // Starts from index 6 and add five more characters
// strpos
// echo strpos($hola,"world!");
echo "<br>";
echo str_word_count($hola); // This returns the number of words in the string
// CASTING TALKS ABOUT HOW YOU CAN CONVERT FROM ONE DATA TYPE TO ANOTHER
echo "<br>";
$a = 4;
$b = 3.5;
$c = "Hello";
$d = true;
var_dump($a);
echo "<br>";
var_dump($b);
echo "<br>";
var_dump($c);
echo "<br>";
var_dump($d);
echo "<br>";
$a = (string) $a;
var_dump($a);
echo "<br>";
$b = (string) $b;
var_dump($b);
echo "<br>";
$d = (string) $d;
var_dump($d);
echo "<br>";
// superglobal variables $GLOBALS[], $_REQUEST[], $_POST[], $_GET[],$_SERVER[]
$name = "John Doe";
function greet(){
    echo "Good afternoon, ".$GLOBALS['name'];
}
greet();
echo "<br>";
// $_SERVER[]
echo $_SERVER['SCRIPT_NAME'];
echo "<br>";
echo $_SERVER['SERVER_PORT'];
echo "<br>";
echo $_SERVER['PHP_SELF'];
echo "<br>";
echo $_SERVER['SERVER_NAME'];
// $-REQUEST[]. This gives us access to post and get request information
    ?>
    <form method='post' action='about.php'>
        <pre>
Name:<input type="text" name="username" >

Email:<input type="text" name="email" >

            <input type="submit" >
</pre>
</form>

<?php
$username = $_REQUEST['username'];
$email = $_REQUEST['email'];

echo "My username is $username and my email is $email";
echo "<br>";
?>
<a href="contact.php?username=emekaUC&email=emekauc@gmail.com">Visit About</a>
<?php require 'footer.php'; ?>
</body>
</html>