<?php
include "db.php";
include "navbar.php";

if(!isset($_GET['id'])) {
    header("Location: records.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM items WHERE id='$id'");
if(mysqli_num_rows($result) == 0) {
    echo "Item not found!";
    exit();
}
$item = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {
    $sku = $_POST['sku'];
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];
    $supplier = $_POST['supplier'];

    $update_query = "UPDATE items SET 
        sku='$sku',
        name='$name',
        quantity='$quantity',
        category='$category',
        supplier='$supplier'
        WHERE id='$id'";

    if(mysqli_query($conn, $update_query)) {
        header("Location: records.php");
        exit();
    } else {
        $error = "Failed to update item!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            background-color: #ffffff;
            padding: 30px;
            max-width: 800px;
            margin: 40px auto;
        }

        h2 {
            color: #203a43;
            font-weight: 600;
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            font-weight: 500;
            color: #203a43;
        }

        input.form-control {
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #ccc;
        }

        .btn-primary {
            background-color: #203a43;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2c5364;
        }

        .alert-danger {
            border-radius: 10px;
        }

        @media (max-width: 600px) {
            .card {
                padding: 20px;
                margin: 20px;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Item</h2>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="post">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>SKU</label>
                <input type="text" name="sku" class="form-control" value="<?php echo htmlspecialchars($item['sku']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($item['name']); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" value="<?php echo $item['quantity']; ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label>Category</label>
                <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($item['category']); ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label>Supplier</label>
                <input type="text" name="supplier" class="form-control" value="<?php echo htmlspecialchars($item['supplier']); ?>">
            </div>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Item</button>
    </form>
</div>

</body>
</html>
