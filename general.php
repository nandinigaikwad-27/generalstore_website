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

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description =$_POST['description'];
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);

    if ($name && $price >= 0 && $quantity >= 0) {
        $sql = "INSERT INTO products (name, description, price, quantity) VALUES ('$name', '$description', $price, $quantity)";
        if ($conn->query($sql) === TRUE) {
            $message = "Product added successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Please enter valid product details.";
    }
}

// Fetch all products to display
$sql = "SELECT * FROM products ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - General Store</title>
    <style>
        body { font-family:Arial; margin: 50px; }
        form { max-width: 400px; margin: auto; }
        input[type=text], input[type=number], textarea {
            width: 100%; padding: 8px; margin: 6px 0 12px 0; box-sizing: border-box;
        }
        input[type=submit] {
            background-color: #4CAF50; color: black; padding: 10px; border: black; cursor: pointer;
            width: 100%;
        }
        input[type=submit]:hover {
            background-color: #45a049;
        }
        .message {
            max-width: 400px; margin: 20px auto; padding: 10px; border-radius: 4px;
        }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #c90418ff; }
        table {
            border-collapse: collapse; width: 90%; margin: 40px ;
        }
        th, td {
            border: 1px solid #ddd; padding: 8px; text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h2, h3 {
            text-align: center;
        }
        .container {
            max-width: 900px;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Product</h2>

    <?php if ($message): ?>
        <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Product Name:</label><br>
        <input type="text" id="name" name="name" required><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description" rows="3"></textarea><br>

        <label for="price">Price ($):</label><br>
        <input type="number" id="price" name="price" step="0.01" min="0" required><br>

        <label for="quantity">Quantity:</label><br>
        <input type="number" id="quantity" name="quantity" min="0" required><br>

        <input type="submit" value="Add Product">
    </form>

    <h3>All Products</h3>

    <?php if ($result && $result->num_rows > 0): ?>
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
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;">No products found.</p>
    <?php endif; ?>
</div>

</body>
</html>

<?php
$conn->close();
?>
