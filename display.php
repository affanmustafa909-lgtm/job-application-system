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

// Session section End.

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <title>Data Display</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="display.php">
                <h4>CRUD With Session</h4>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="register.php">Apply Now</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="display.php">Applications</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="logout.php">logout</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-warning fw-bold" href="display.php">Welcome <?php echo $name; ?>
                            <img class="profile" src="upload/<?php echo $dp; ?>"></a>

                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container m-5">
        <div class="row d-flex justify-content-center">
            <h2 class="text-center text-info">Applications</h2>
            <!-- <h6 class="text-center text-info"><?php echo $name; ?></h6>
      <h2 class="text-center text-info"><?php echo $aid; ?></h2> 
      <img class="profile" src="upload/<?php echo $dp; ?>">  -->


            <div class="col-lg-12 border p-5">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Applied For</th>
                            <th scope="col">Qualification</th>
                            <th scope="col">Email</th>
                            <th scope="col">Contact #</th>
                            <th scope="col">Image</th>
                            <th colspan="3" class="text-center">Oppression</th>
                            <!-- <th scope="col">Status</th> -->
                        </tr>
                    </thead>
                    <tbody>

                        <?php

                        include('connection.php');

                        //  Select Query 

                        $selectquery = " SELECT * FROM job_registration";

                        $query = mysqli_query($conn, $selectquery);

                        while ($result = mysqli_fetch_array($query)) {

                        ?>

                            <tr>
                                <th scope="row"><?php echo $result['ID']; ?></th>
                                <td><?php echo $result['CName']; ?></td>
                                <td><?php echo $result['Apply_for']; ?></td>
                                <td><?php echo $result['Degree']; ?></td>
                                <td><?php echo $result['Email']; ?></td>
                                <td><?php echo $result['Contact']; ?></td>
                                <td><img id="display-img" src="upload/<?php echo $result['Image']; ?>"></td>
                                <td><a href="update.php?ID=<?php echo $result['ID']; ?>" class="text-light" data-bs-toggle="tooltip"
                                        data-bs-placement="bottom" title="Update"><i class="far fa-edit ms-3"></i></a></td>
                                <td><a href="detail.php?ID=<?php echo $result['ID']; ?>" class="text-light" data-bs-toggle="tooltip"
                                        data-bs-placement="bottom" title="user"><i class="far fa-user ms-3"></i></a></td>
                                <td><a href="delete.php?ID=<?php echo $result['ID']; ?>" class="text-light" data-bs-toggle="tooltip"
                                        data-bs-placement="bottom" title="Delete"><i class="far fa-trash ms-3"></i></a></td>
                                <td>
                                </td>

                            </tr>

                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <h2 class="text-center text-info"><?php echo $name; ?></h2>

    <!-- <img class="profile" src="upload/<?php echo $dp; ?>"> -->


    <!-- <h5 class="text-center text-info"><?php echo $name; ?></h5> -->




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>