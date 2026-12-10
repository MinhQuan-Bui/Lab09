<?php
require_once("settings.php");
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <style>
        table {
            border-collapse: collapse;
            width: 65%;
            margin-top: 16px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Search Results</h1>

    <?php
    if (!$conn) {
        echo "<p>Database connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</p>";
    } else {
        if (isset($_GET['model']) && trim($_GET['model']) !== "") {
            $model = mysqli_real_escape_string($conn, trim($_GET['model']));
            $sql = "SELECT * FROM cars WHERE model LIKE '%$model%'";
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                echo "<table>";
                echo "<thead><tr><th>ID</th><th>Make</th><th>Model</th><th>Price</th><th>Year</th></tr></thead>";
                echo "<tbody>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['car_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['make']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['model']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['yom']) . "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No matching cars found.</p>";
            }
        } else {
            echo "<p>Please enter a model to search.</p>";
        }

        mysqli_close($conn);
    }
    ?>

    <p><a href="search_form.php">Back to Search</a> | <a href="cars.php">View All Cars</a></p>
</body>
</html>