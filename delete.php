<?php

    include ('connection.php');

// First of all target in id from database table id. 

    $ids = $_GET['ID'];

// Delete Query

    $deletequery = " DELETE FROM `job_registration` WHERE ID={$ids} ";

    $query = mysqli_query($conn, $deletequery);

// Path or Location after deleting Data. 
    header('location:display.php');

?>