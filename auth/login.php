<?php
session_start();

// If already logged in
if (isset($_SESSION['admin'])) {
    header("Location: ../dashboard/index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - NMApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto">

        <div class="card shadow p-4">
            <h4 class="text-center mb-3">Admin Login</h4>

            <!-- Error Message -->
            <?php if (isset($_GET['error'])) { ?>
                <div class="alert alert-danger">
                    Invalid Username or Password
                </div>
            <?php } ?>

            <form action="login_process.php" method="POST">
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                <button class="btn btn-primary w-100">Login</button>
            </form>
        </div>

    </div>
</div>

</body>
</html>