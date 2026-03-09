<?php

session_start();

if (!isset($_SESSION['aid'])) {
  header('location:index.php');
} else {
  $aid = $_SESSION['aid'];
  $name = $_SESSION['cname'];
  $dp = $_SESSION['image'];
  ?>
  <?php
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>This is Test Page</h1>

    <h3>My name is <?php echo $name; ?>  </h3>


    <img class="profile" src="upload/<?php echo $dp; ?>" width='500'> 



</body>
</html>