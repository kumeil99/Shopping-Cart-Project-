<?php
include('config/db_connect.php');
session_start();
$order_id = $_GET['id'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Order Success</title>
  <link rel="stylesheet" href="config/style.css">
</head>
<body>
  <h2>🎉 Thank you for your order!</h2>
  <p>Your order ID is: <strong>#<?php echo htmlspecialchars($order_id); ?></strong></p>
  <a href="index.php" class="btn">Go back to Home</a>
</body>
</html>
