<?php
include('config/db_connect.php');
include 'includes/header.php';
if (session_status() === PHP_SESSION_NONE)
session_start();

$cart = $_SESSION['cart'] ?? [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize user input and validation of data 
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    // Validate inputs
    if ($name === '') $errors['name'] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Valid email is required';
    if ($address === '') $errors['address'] = 'Address is required';
    if (empty($cart)) $errors['cart'] = 'Your cart is empty!';

    // If no errors — proceed to save order
    if (!$errors) {
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        // Insert into orders table
        $stmt = $conn->prepare("INSERT INTO orders ( name, email, address, total) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $name, $email, $address, $total);

        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;

            // Insert each item into order_items
            $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?, ?, ?, ?)");
            foreach ($cart as $pid => $item) {
                $stmtItem->bind_param("iiid", $order_id, $pid, $item['quantity'], $item['price']);
                $stmtItem->execute();
            }

            // Clear cart and redirect
            unset($_SESSION['cart']);
            header("Location: order_success.php?id=$order_id");
            exit;
        } else {
            $errors['db'] = "Database error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="config/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #bea7a7ff;
           
        }
        .checkout-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #444;
        }
        form input, form textarea, form button {
            width: 100%;
            margin: 8px 0;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        form button {
            background: #2ecc71;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        form button:hover {
            background: #27ae60;
        }
        .error {
            color: #e74c3c;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Checkout</h2>

    <?php if ($errors): ?>
        <div class="error-box">
            <?php foreach ($errors as $err): ?>
                <p class="error">⚠️ <?php echo htmlspecialchars($err); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name:</label>
        <input type="text" name="name" placeholder="Enter your name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        
        <label>Email:</label>
        <input type="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        
        <label>Address:</label>
        <textarea name="address" placeholder="Enter your delivery address"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>

        <button type="submit">Confirm Order</button>

    </form>
</div>

<?php include 'includes/footer.php'; ?>

</body>


</html>

