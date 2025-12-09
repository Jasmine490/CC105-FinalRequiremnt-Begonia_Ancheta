<?php 
session_start();
include "db.php";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) == 1) {
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Incorrect username or password.";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>IMS Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            padding: 30px;
            background-color: #ffffff;
        }

        h3 {
            color: #203a43;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #203a43;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2c5364;
        }

        input.form-control {
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #ccc;
        }

        .alert-danger {
            border-radius: 10px;
        }

        @media (max-width: 500px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
        <div class="card p-4" style="max-width:400px; width:100%;">
            <h3 class="text-center mb-4">Inventory Login</h3>

            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="post">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="mb-4">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button class="btn btn-primary w-100" name="login">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
