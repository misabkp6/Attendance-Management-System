<?php
include 'Includes/dbcon.php';
session_start();

// Ensure that we have the email and role stored in session
if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    header("Location: forgotPassword.php");
    exit();
}

$email = $_SESSION['email'];
$role = $_SESSION['role'];

if (isset($_POST['reset_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if the passwords match
    if ($new_password === $confirm_password) {
        // Hash the password using MD5
        $hashed_password = md5($new_password);

        // Update the password in the database
        if ($role == 'admin') {
            $query = "UPDATE tbladmin SET password = '$hashed_password' WHERE emailAddress = '$email'";
        } elseif ($role == 'teacher') {
            $query = "UPDATE tblclassteacher SET password = '$hashed_password' WHERE emailAddress = '$email'";
        }

        $result = mysqli_query($conn, $query);

        if ($result) {
            echo "<div class='alert alert-success'>Password reset successfully!</div>";
            // Optionally log the user in automatically or redirect them
            session_destroy();  // Destroy the session after resetting
            header("Location: index.php");  // Redirect to the login page
        } else {
            echo "<div class='alert alert-danger'>Error updating password. Please try again.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Passwords do not match!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Reset Password</title>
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
                                        <h1 class="h4 text-gray-900 mb-4">Reset Your Password</h1>
                                    </div>
                                    <form class="user" method="post" action="">
                                        <div class="form-group">
                                            <input type="password" class="form-control" required name="new_password" placeholder="Enter New Password">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control" required name="confirm_password" placeholder="Confirm New Password">
                                        </div>
                                        <div class="form-group">
                                            <!--<input type="submit" class="btn btn-primary btn-block" value="Reset Password" name="reset_password" />-->
                                            <button type="submit" class="btn btn-primary btn-block" value="Reset Password" name="reset_password">Reset Password</button>
                                        </div>
                                    </form>

                                    <hr>
                                    <div class="text-center">
                                        <a class="font-weight-bold small" href="forgotPassword.php">Back to Forgot Password?</a>
                                    </div>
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
