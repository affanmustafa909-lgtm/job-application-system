<?php

include 'connection.php';

$ids = $_GET['ID'];

$status = $_GET['status'];

$statusUpdate = "UPDATE job_registration SET status=$status WHERE ID='$ids'";

$query = mysqli_query($conn, $statusUpdate);

header('location: display.php');
