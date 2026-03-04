<?php
session_start();

if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $qty = max(1, (int)$_POST['quantity']);
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] = $qty;
    }
}

if (isset($_POST['remove'])) {
    $id = (int)$_POST['id'];
    unset($_SESSION['cart'][$id]);
}

header('Location: cart.php');
