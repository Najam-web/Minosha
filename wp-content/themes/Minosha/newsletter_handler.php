<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize the email
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

    // Validate the email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email address. Please try again.";
        exit;
    }

    // Save the email to a file (for demo purposes, replace this with your database logic)
    $file = 'subscribers.txt'; // File to store emails
    if (file_put_contents($file, $email . PHP_EOL, FILE_APPEND)) {
        echo "Thank you for subscribing!";
    } else {
        echo "An error occurred. Please try again.";
    }
} else {
    echo "Invalid request.";
}
