<?php

    $username = "root";
    $password = "";
    $server = "localhost";
    $database = "crud";

// connection Query

    $conn = mysqli_connect($server, $username, $password, $database);

    if($conn){
        // echo "connection Successfull..";
        ?> 
        <script>
            // alert('Connection Successfull.');
        </script>

        <?php
    }
    else{
        ?>
        <script>
            // alert('No! Connection.');
        </script>

        <?php
    }


?>