<?php include "db.php"; include "navbar.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .container {
            margin-top: 40px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            background-color: #ffffff;
            padding: 30px;
        }

        h2 {
            color: #203a43;
            font-weight: 600;
        }

        input.form-control {
            border-radius: 10px;
            padding: 8px;
            border: 1px solid #ccc;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background-color: #203a43;
            color: #fff;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f2f2f2;
        }

        .btn-outline-primary {
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background-color: #203a43;
            color: #fff;
            border-color: #203a43;
        }

        .btn-danger {
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background-color: #a83232;
            border-color: #a83232;
        }

        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2>Inventory Records</h2>
            <form method="get" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" style="max-width: 300px;" placeholder="Search...">
                <button class="btn btn-primary">Search</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Qty</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $search = isset($_GET['search']) ? $_GET['search'] : "";
                    $result = mysqli_query($conn, 
                        "SELECT * FROM items WHERE name LIKE '%$search%' OR sku LIKE '%$search%'");

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "
                        <tr>
                            <td>{$row['sku']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['quantity']}</td>
                            <td>{$row['category']}</td>
                            <td>{$row['supplier']}</td>
                            <td>
                                <a href='edit-item.php?id={$row['id']}' class='btn btn-outline-primary btn-sm'>Edit</a>
                                <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                            </td>
                        </tr>
                        ";
                    }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
