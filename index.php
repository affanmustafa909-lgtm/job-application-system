<?php
//                        (Session)
session_start();


include('connection.php');

if (isset($_POST['login'])) {
    $name = $_POST['cname'];
    $email = $_POST['email'];

    //  Query

    $sql = "SELECT * FROM `job_registration` WHERE `CName`='$name' AND `Email`='$email'";

    $result = mysqli_query($conn, $sql);

    $row = mysqli_num_rows($result);

    if ($row > 0) {
        $row1 = mysqli_fetch_assoc($result);
        $_SESSION['aid'] = $row1['ID'];
        $_SESSION['cname'] = $row1['CName'];
        $_SESSION['image'] = $row1['Image'];
        header('location:display.php');
    } else {
?>
        <script>
            alert("User name & Email not match");
        </script>
<?php
    }
}

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="account-login section m-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-10 offset-md-1 col-12">
                    <form class="card login-form" method="POST" enctype="multipart/form-data">
                        <div class="card-body">
                            <h2 class="text-center text-success">Login</h2>
                            <div class="form-group input-group">
                                <label for="reg-fn">Full Name</label>
                                <input class="form-control" type="text" name="cname" id="reg-email">
                            </div>
                            <div class="form-group input-group">
                                <label for="reg-fn">Email</label>
                                <input class="form-control" type="text" name="email" id="reg-pass">
                            </div>
                            <div class="button">
                                <button class="btn btn-success" type="submit" name="login">Login</button>
                            </div>
                            <p class="outer-link">Don't have an account? <a href="register.php">Register here </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>