<?php
// Database connection parameters
$host = 'localhost';
$dbname = 'general_store';
$username = 'root';  // change if needed
$password = '';      // change if needed

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$searchTerm = '';
$results = [];

if (isset($_GET['query'])) {
    $searchTerm = $conn->$_GET['query'];
    if ($searchTerm !== '') {
        $sql = "SELECT * FROM products WHERE name LIKE '%$searchTerm%' ORDER BY id DESC";
        $queryResult = $conn->query($sql);
        if ($queryResult) {
            while ($row = $queryResult->fetch_assoc()) {
                $results[] = $row;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Products - General Store</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 800px; margin: auto; }
        input[type=text] {
            width: 80%; padding: 8px; margin-right: 10px; box-sizing: border-box;
        }
        input[type=submit] {
            padding: 8px 16px; background-color: #4CAF50; color: white; border: none; cursor: pointer;
        }
        input[type=submit]:hover {
            background-color: #45a049;
        }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; color: #333; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h1>Search Products</h1>
    <form method="GET" action="">
        <input type="text" name="query" placeholder="Enter product name" value="<?php echo $searchTerm; ?>" required>
        <input type="submit" value="Search">
    </form>

    <p><a href="general.php">&larr; Back to Product List</a></p>

    <?php if ($searchTerm !== ''): ?>
        <h2>Search Results for "<?php echo $searchTerm; ?>"</h2>
        <?php if (count($results) > 0): ?>
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price ($)</th>
                    <th>Quantity</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($results as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo $product['name']; ?></td>
                        <td><?php echo $product['description']; ?></td>
                        <td><?php echo $product['price'], 2; ?></td>
                        <td><?php echo $product['quantity']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>

<?php
$conn->close();
?>
