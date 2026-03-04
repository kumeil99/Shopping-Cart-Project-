<?php
include('config/db_connect.php');

// Validate fields
if (!isset($_POST['name'], $_POST['email'], $_POST['message'])) {
    header("Location: contact.php?error=missing_fields");
    exit();
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$message = trim($_POST['message']);

// Prepare SQL to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {

    // Send email to owner
    $to = "ahmadkumail95@gmail.com";
    $subject = "New Contact Form Message";
    $body = "Name: $name\nEmail: $email\nMessage:\n$message";
    $headers = "From: <$email>";

    mail($to, $subject, $body, $headers);

    header("Location: contact.php?success=1");
    exit();

} else {
    header("Location: contact.php?error=database");
    exit();
}
?>


