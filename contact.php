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
$username = $_REQUEST['username'];

$email = $_REQUEST['email'];
echo $username." ".$email;

?>
<?php require 'footer.php'; ?>
</body>
</html>