<?php
include 'Includes/dbcon.php';
session_start();

if (isset($_POST['submit'])) {
    $role = $_POST['role'];
    $email = $_POST['email'];

    if ($role == "admin") {
        $query = "SELECT * FROM tbladmin WHERE emailAddress = '$email'";
    } elseif ($role == "teacher") {
        $query = "SELECT * FROM tblclassteacher WHERE emailAddress = '$email'";
    } else {
        echo "<div class='alert alert-danger'>Invalid role selected!</div>";
        exit();
    }

    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo "<div class='alert alert-danger'>Query failed: " . mysqli_error($conn) . "</div>";
        exit();
    }

    if (mysqli_num_rows($result) > 0) {
        // If the email exists, proceed to password reset page
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;
        header("Location: resetPassword.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Email not found in the selected role.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Forgot Password</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/ruang-admin.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-login">
    <div class="container-login">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card shadow-sm my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="login-form">
                                    <div class="text-center">
                                        <img src="img/logo/attnlg.jpg" style="width:100px;height:100px">
                                        <br><br>
                                        <h1 class="h4 text-gray-900 mb-4">Forgot Password</h1>
                                    </div>
                                    <form class="user" method="post" action="">
                                        <div class="form-group">
                                            <select class="form-control" name="role" required>
                                                <option value="">Select Role</option>
                                                <option value="admin">Administrator</option>
                                                <option value="teacher">Class Teacher</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input type="email" class="form-control" required name="email" placeholder="Enter Email Address">
                                        </div>
                                        <div class="form-group">
                                            <input type="submit" class="btn btn-primary btn-block" value="Submit" name="submit" />
                                        </div>
                                    </form>

                                  
                            
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
