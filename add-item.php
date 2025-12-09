<?php include "db.php"; include "navbar.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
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
            transition: all 0.3s ease;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background-color: #2c5364;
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
<div class="container">
    <div class="card">
        <h2>Add New Item</h2>
        <form action="save-item.php" method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>SKU</label>
                    <input type="text" name="sku" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Supplier</label>
                    <input type="text" name="supplier" class="form-control">
                </div>
            </div>

            <div class="text-center">
                <button class="btn btn-primary">Save Item</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
