<?php
// includes/header.php
?>
<!DOCTYPE html>
<html>
<head>
    <title> Kumail's Royal Cosmetics</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">
    <div class="container">
        <h1 class="logo">
            <a href="index.php">
                <!-- <img src="https://img.icons8.com/ios-filled/50/000000/shopping-cart.png" alt="Logo" class="logo-image">  -->
                 <img src ="/TUTS/task-manager/cart-project/classes/cosmo.png" alt="Logo" class="logo-image">
                 Kumail's Royal</a></h1>

        <nav class="nav">

        <!-- Search Bar Addition -->

        <form action="search.php" method="GET" class="search-form">
  <input type="text" name="q" placeholder="Search products..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
  <select name="category">
    <option value="">All</option>
    <option value="skincare">Skincare</option>
    <option value="makeup">Makeup</option>
    <option value="fragrance">Fragrance</option>
  </select>
  <button type="submit">Search</button>
</form>


            <a href="index.php">Main Menu</a>
            <a href="cart.php">My Cart</a>
            
            <a href="checkout.php">Checkout</a>
      <a href="contact.php">Contact</a>

      <a href="wishlist.php">❤️ Wishlist (<?= count($_SESSION['wishlist'] ?? []) ?>)</a>

     <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>





        </nav>
    </div>
</header>

<main class="content">
    
