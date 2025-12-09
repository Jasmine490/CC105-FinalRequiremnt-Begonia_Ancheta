<?php
include "db.php";

if(isset($_POST['sku']) && isset($_POST['name']) && isset($_POST['quantity'])) {

    $sku = mysqli_real_escape_string($conn, $_POST['sku']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $quantity = (int)$_POST['quantity'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $supplier = mysqli_real_escape_string($conn, $_POST['supplier']);

    $check = mysqli_query($conn, "SELECT * FROM items WHERE sku='$sku'");
    if(mysqli_num_rows($check) > 0){
        $error = "SKU already exists!";
    } else {

        $query = "INSERT INTO items (sku, name, quantity, category, supplier) VALUES ('$sku', '$name', '$quantity', '$category', '$supplier')";
        if(mysqli_query($conn, $query)){
            header("Location: records.php"); 
            exit();
        } else {
            $error = "Failed to save item!";
        }
    }

} else {
    $error = "Please fill in all required fields!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Save Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            background-color: #ffffff;
            padding: 30px;
            max-width: 500px;
            text-align: center;
        }

        .btn-primary {
            background-color: #203a43;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            width: 100%;
            margin-top: 20px;
        }

        .btn-primary:hover {
            background-color: #2c5364;
        }

        .alert-danger {
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="card">
    <?php if(isset($error)) {
        echo "<div class='alert alert-danger'>$error</div>";
        echo "<a href='add-item.php' class='btn btn-primary mt-3'>Back</a>";
    } ?>
</div>
</body>
</html>
