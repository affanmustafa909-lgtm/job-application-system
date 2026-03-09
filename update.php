<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update_Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="display.php"><h4>CRUD_2</h4></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Apply Now</a>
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


  <div class="container m-5">
    <div class="row d-flex justify-content-center">
        <div class="col-6 border p-5">
        <div class="row">

        <?php

// Connection include
        include ('connection.php');

// update Query 

//  $_GET['id'] get from display page. 
//  line No 94. <td><a href="update.php?id=<?php echo $result['id']; ? />
//  page update.php  concet ?id=<?php echo $result['id']; ? echo Copy from line number 82.

    $ids = $_GET['ID'];

    $showquery = " SELECT * FROM job_registration WHERE ID ={$ids}";

    $showdata = mysqli_query($conn, $showquery);

    $data = mysqli_fetch_array($showdata);

//          $data variable use in input value="".


        if(isset($_POST['submit'])){

            $idupdate = $_GET['ID'];
            
            $name = $_POST['cname'];
            $job_post = $_POST['job_post'];
            $qualification = $_POST['qualification'];
            $email = $_POST['email'];
            $mobile = $_POST['mobile'];                  
            $image = $_FILES['image']; 
            $filename = $image['name'];
            move_uploaded_file($image['tmp_name'],'upload/'.$filename);   

//          update Query for database record updated.

            $query = "UPDATE job_registration SET CName='$name', Apply_for='$job_post', Degree='$qualification',
             Email='$email', Contact='$mobile', Image='$filename'  WHERE ID=$idupdate"; 

                        $result = mysqli_query($conn, $query);

                        if($result){
                            header('location:display.php');
                        }else{
                            ?>
                            <script>
                                alert("Sorry! Data no Updated..");
                            </script>
                            
                            <?php
                        }
                    }

                
                    ?>
           
            <form class="bg-info p-3" action="" method="POST" enctype="multipart/form-data">
            <h2 class="text-center text-danger">Update Application Form</h2>
            <div class="col-6 m-2">
              Enter Your Name:  <input type="text" class="form-control" value="<?php echo $data['CName']; ?>" name="cname">
            </div>
            <div class="col-6 m-2">
              Apply For:   <input type="text" class="form-control" value="<?php echo $data['Apply_for']; ?>" name="job_post">
            </div>

            <div class="col-6 m-2">
            Qualification: <input type="text" class="form-control" value="<?php echo $data['Degree']; ?>" name="qualification">
            </div>
            <div class="col-6 m-2">
               Email: <input type="text" class="form-control" value="<?php echo $data['Email']; ?>" name="email">
            </div>

            <div class="col-6 m-2">
               Contact #: <input type="text" class="form-control" value="<?php echo $data['Contact']; ?>" name="mobile">
            </div>
            <div class="col-6 m-2">
            Image: <input type="file" class="form-control" value="<?php echo $data['Image']; ?>" name="image">
            </div>
            <div class="col-6 m-3">
            <button class="btn btn-success" name="submit">Update</button>
            </div>
            </form>

            </div>
        </div>
    </div>
  </div>

   

</nav>
</body>
</html>