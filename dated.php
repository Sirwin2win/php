<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <h1>Hello Date method</h1>
    <?php
    /*
    Characters used to format date and time
            DATE
Y = year (2025)
y = year (25)
m = month
d = day
            TIME
h = hour
i = minutes
s = seconds
    */
$dated = Date("Y:m:d");
echo $dated;
$time = Date("h:i:s");
echo '<br>';
echo $time;
// Exception or error handling in PHP
/*
Errors or exceptions are part of our programs, it could be caused by bad syntax, or hardware issues.
Error handling is a way of managing the error so that it doesn't crash our program.
We can achieve that using try...catch and finally block. They are usually from a function or objects
*/



?>

<?php require 'footer.php'; ?>
</body>
</html>