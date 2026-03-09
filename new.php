<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

include ('connection.php');

session_start();

$name = $_SESSION['cname'];
$id = $_SESSION['aid'];
?>

<h1> <?php echo $name ;?>  </h1>
<p> <?php echo $id ;?>  </p>






</body>
</html>