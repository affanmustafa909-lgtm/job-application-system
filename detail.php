<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <title>Data Display</title>
</head>

<body>
    <?php

    // Connection include
    include('connection.php');

    // update Query 

    //  $_GET['id'] get from display page. 
    //  line No 61. <td><a href="update.php?id=<?php echo $result['id']; ? />
    //  page update.php  concet ?id=<?php echo $result['id']; ? echo Copy from line number 54.

    $ids = $_GET['ID'];

    $showquery = " SELECT * FROM job_registration WHERE ID =$ids";

    $showdata = mysqli_query($conn, $showquery);

    $data = mysqli_fetch_assoc($showdata); ?>

    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                <div class="details-card">
                    <div class="card m-5" style="width: 20rem;">
                        <img src="upload/<?php echo $data['Image']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $data['CName'] ?></h5>
                            <p class="card-text"><?php echo $data['Email'] ?></p>
                            <a href="#" class="btn btn-primary">Ph:<?php echo $data['Contact'] ?> </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>