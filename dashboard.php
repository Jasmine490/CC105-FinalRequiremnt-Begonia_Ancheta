<?php
include "db.php";
include "navbar.php";

$totalItemsQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM items");
$totalItems = mysqli_fetch_assoc($totalItemsQuery)['total'];

$lowStockQuery = mysqli_query($conn, "SELECT COUNT(*) as low FROM items WHERE quantity <= 5");
$lowStock = mysqli_fetch_assoc($lowStockQuery)['low'];

$suppliersQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT supplier) as totalSuppliers FROM items");
$totalSuppliers = mysqli_fetch_assoc($suppliersQuery)['totalSuppliers'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            color: #203a43;
        }

        h2 {
            color: #ffffff;
            text-align: center;
            margin-bottom: 30px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            padding: 30px;
            background-color: #ffffff;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
        }

        .card h5 {
            color: #203a43;
            font-weight: 600;
        }

        .card h2 {
            color: #0f172a;
            font-weight: 700;
            margin-top: 10px;
        }

        .card h2.text-danger {
            color: #d9534f;
        }

        @media (max-width: 768px) {
            .row.g-4 {
                row-gap: 20px;
            }
        }
    </style>
</head>

<body>
<div class="container mt-4">
  <h2 class="fw-bold mb-4 text-center">Dashboard</h2>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card p-4">
        <h5>Total Items</h5>
        <h2 class="fw-bold"><?php echo $totalItems; ?></h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-4">
        <h5>Low Stock</h5>
        <h2 class="fw-bold text-danger"><?php echo $lowStock; ?></h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-4">
        <h5>Suppliers</h5>
        <h2 class="fw-bold"><?php echo $totalSuppliers; ?></h2>
      </div>
    </div>
  </div>
</div>
</body>
</html>
