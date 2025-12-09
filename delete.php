<?php
include "db.php";

if(!isset($_GET['id'])) {
    header("Location: records.php");
    exit();
}

$id = $_GET['id'];

$delete_query = "DELETE FROM items WHERE id='$id'";
if(mysqli_query($conn, $delete_query)) {
    header("Location: records.php");
    exit();
} else {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Delete Item</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        <style>
            body {
                background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                color: #ffffff;
            }
            .card {
                background-color: #ffffff;
                color: #203a43;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.3);
                text-align: center;
                max-width: 500px;
            }
            .btn-primary {
                background-color: #203a43;
                border: none;
                padding: 10px 20px;
                border-radius: 10px;
                margin-top: 20px;
            }
            .btn-primary:hover {
                background-color: #2c5364;
            }
        </style>
    </head>
    <body>
        <div class='card'>
            <h2>Failed to delete item!</h2>
            <a href='records.php' class='btn btn-primary'>Back to Records</a>
        </div>
    </body>
    </html>
    ";
}
?>
