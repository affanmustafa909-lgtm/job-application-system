<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="display.php">
                <h4>CRUD_2</h4>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="register.php">Apply Now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="display.php">Applications</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Application Form -->

    <div class="container m-5">
        <div class="row d-flex justify-content-center">
            <div class="col-6 border p-5">
                <div class="row">
                    <form class="bg-info p-3" action="" method="POST" enctype="multipart/form-data">
                        <h2 class="text-center text-danger">Job Application Form</h2>
                        <div class="col-6 m-2">
                            Enter Your Name: <input type="text" class="form-control" name="cname" placeholder="Name">
                        </div>
                        <div class="col-6 m-2">
                            Apply For: <input type="text" class="form-control" name="job_post" placeholder="Job Post">
                        </div>
                        <div class="col-6 m-2">
                            Qualification: <input type="text" class="form-control" name="qualification" placeholder="Qualification">
                        </div>
                        <div class="col-6 m-2">
                            Email: <input type="text" class="form-control" name="email" placeholder="Email">
                        </div>
                        <div class="col-6 m-2">
                            Contact #: <input type="text" class="form-control" name="mobile" placeholder="Mobile">
                        </div>
                        <div class="col-6 m-2">
                            Reference: <input type="file" class="form-control" name="image" placeholder="Reference">
                        </div>
                        <div class="col-6 m-3">
                            <button class="btn btn-success" name="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php

    // Connection include
    include('connection.php');


    // Conditions

    if (isset($_POST['submit'])) {
        $name = $_POST['cname'];
        $job_post = $_POST['job_post'];
        $qualification = $_POST['qualification'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $image = $_FILES['image'];
        $filename = $image['name'];
        move_uploaded_file($image['tmp_name'], 'upload/' . $filename);

        //      Insert Query 

        $insertquery = "INSERT INTO `job_registration`(CName, Apply_for, Degree, Email, Contact, Image) 
        VALUES ('$name','$job_post','$qualification','$email','$mobile','$filename')";

        $result = mysqli_query($conn, $insertquery);

        if ($result) {
            header('location:index.php');
        } else {
    ?>
            <script>
                alert("Sorry! Data not Inserted..");
            </script>

    <?php
        }
    }

    ?>



    <!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script> -->
    </nav>
</body>

</html>