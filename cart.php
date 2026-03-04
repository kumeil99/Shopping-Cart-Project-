<?php

include 'includes/header.php';
include('config/db_connect.php');
require_once 'classes/Cart.php';

$cart = new Cart();

if (isset($_POST['remove'])) {
    $cart->removeItem($_POST['id']);
}

if (isset($_POST['clear'])) {
    $cart->clearCart();
}

$items = $cart->getItems();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>🛒 Your Shopping Cart</h2>

<?php if (empty($items)): ?>
    <p>No items in the cart yet.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>

        <!-- <?php foreach ($items as $id => $item): ?>
        <tr>
            <td><?= $item['name'] ?></td>
            <td>Rs <?= $item['price'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>Rs <?= $item['price'] * $item['quantity'] ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" name="remove">Remove</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?> -->




<tr>
  <td><?= htmlspecialchars($item['name']) ?></td>
  <td>Rs <?= $item['price'] ?></td>
  <td>
    <form method="POST" action="cart_update.php" style="display:inline;">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" style="width:60px;">
      <button type="submit" name="update">Update</button>
    </form>
  </td>
  <td>Rs <?= $item['price'] * $item['quantity'] ?></td>
</tr>





    </table>

    <h3>Total: Rs <?= $cart->getTotal() ?></h3>

    <form method="POST">
        <button type="submit" name="clear" class="btn">Clear Cart</button>
    </form>

    <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>


    <a href="index.php" class="btn">⬅ Back to Products</a>
<?php endif; ?>

</body>

<?php include 'includes/footer.php'; ?>


</html>
