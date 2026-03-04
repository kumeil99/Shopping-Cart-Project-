<?php
include 'includes/header.php';
include('config/db_connect.php');
require_once 'classes/Cart.php';

// session_start();
$cart = new Cart();

$products = [
    1 => ['name' => 'Hair Gel', 'price' => 250, 'image' => 'images/hair_gel.png'],
    2 => ['name' => 'Trimmer', 'price' => 3500, 'image' => 'images/trimmer.png'],
    3 => ['name' => 'Hair Dryer', 'price' => 1800, 'image' => 'images/hair_dryer.png'],
    4 => ['name' => 'Comb', 'price' => 150, 'image' => 'images/comb.png'],
    5 => ['name' => 'Shampoo', 'price' => 300, 'image' => 'images/shampoo.png'],
    6 => ['name' => 'Conditioner', 'price' => 400, 'image' => 'images/conditioner.png'],
    7 => ['name' => 'Beard Oil', 'price' => 600, 'image' => 'images/beard_oil.png'],
    8 => ['name' => 'Aftershave', 'price' => 450, 'image' => 'images/aftershave.png'],
    9 => ['name' => 'Face Wash', 'price' => 350, 'image' => 'images/face_wash.png'],
    10 => ['name' => 'Moisturizer', 'price' => 500, 'image' => 'images/moisturizer.png'],
    11 => ['name' => 'Sunscreen', 'price' => 700, 'image' => 'images/sunscreen.png'],
    12 => ['name' => 'Body Lotion', 'price' => 550, 'image' => 'images/body_lotion.png'],
    13 => ['name' => 'Deodorant', 'price' => 300, 'image' => 'images/deodorant.png'],
    14 => ['name' => 'Cologne', 'price' => 1200, 'image' => 'images/cologne.png'],
    15 => ['name' => 'Hair Serum', 'price' => 800, 'image' => 'images/hair_serum.png'],
    16 => ['name' => 'Hair Wax', 'price' => 400, 'image' => 'images/hair_wax.png'],
    17 => ['name' => 'Pomade', 'price' => 450, 'image' => 'images/pomade.png'],
    18 => ['name' => 'Beard Balm', 'price' => 650, 'image' => 'images/beard_balm.png'],
    19 => ['name' => 'Shaving Cream', 'price' => 350, 'image' => 'images/shaving_cream.png'],
    20 => ['name' => 'Razor', 'price' => 1500, 'image' => 'images/razor.png'],
    21 => ['name' => 'Electric Shaver', 'price' => 5000, 'image' => 'images/electric_shaver.png'],
    22 => ['name' => 'Nose Trimmer', 'price' => 1200, 'image' => 'images/nose_trimmer.png'],
    23 => ['name' => 'Hair Clippers', 'price' => 4000, 'image' => 'images/hair_clippers.png'],
    24 => ['name' => 'Scissors', 'price' => 800, 'image' => 'images/scissors.png'],
    25 => ['name' => 'Hair Brush', 'price' => 600, 'image' => 'images/hair_brush.png']
];

if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $cart->addItem($id, $products[$id]['name'], $products[$id]['price']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Add to Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 class="section-title">Our Products</h2>

<div class="product-grid">
    <?php foreach ($products as $id => $product): ?>
        <div class="product-card">
            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" width="150" height="150">
            <h3><?= htmlspecialchars($product['name']) ?></h3>
            <p>Price: Rs <?= htmlspecialchars($product['price']) ?></p>

            <!-- Add to Cart Form -->
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?= $id ?>">
                <button type="submit" name="add_to_cart">🛒 Add to Cart</button>
            </form>

            <!-- Wishlist Form -->
            <form method="POST" action="wishlist_toggle.php" style="display:inline;">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <button type="submit" name="toggle">♡ Wishlist</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<a href="cart.php" class="btn">View Cart</a>

<?php include 'includes/footer.php'; ?>

</body>
</html>
