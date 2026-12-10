<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Cars</title>
</head>
<body>
    <h1>Search Car by Model</h1>

    <!-- Dùng method="get" vì file xử lý nhận dữ liệu qua $_GET['model'] -->
    <form action="search_result.php" method="get">
        <label for="model">Car Model:</label>
        <input type="text" name="model" id="model" placeholder="e.g. X3, Astra, Corolla...">
        <input type="submit" value="Search">
    </form>

    <p><a href="cars.php">View all cars</a></p>
</body>
</html>