<?php
session_start();

// Make sure product_id is sent
if (isset($_POST['product_id'])) {
    $product_id = (int) $_POST['product_id']; // Typecast for safety

    // Initialize wishlist array if not already
    if (!isset($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = [];
    }

    // If product already in wishlist → remove it
    if (in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$product_id]);
    } 
    // Otherwise, add it
    else {
        $_SESSION['wishlist'][] = $product_id;
    }

    // Go back to the main page safely
    header('Location: index.php');
    exit;
} 
else {
    // If accessed without product_id, go back to index
    header('Location: index.php');
    exit;
}
?>

