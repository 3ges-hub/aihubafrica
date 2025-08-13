<?php
require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Database connection details from .env
$servername = $_ENV['DB_HOST'];
$username = $_ENV['DB_USERNAME'];
$password = $_ENV['DB_PASSWORD'];
$dbname = $_ENV['DB_DATABASE'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $agree = isset($_POST['agree']) ? $_POST['agree'] : null;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit;
    }

    if (!$agree) {
        echo "You must agree to the terms and privacy policy.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        $subject = "Thank you for subscribing!";
        $message = "You have successfully subscribed to our newsletter.";
        mail($email, $subject, $message);

        echo "Thank you for subscribing! You will receive updates in your inbox.";
    } else {
        echo "There was an error with your subscription. Please try again later.";
    }

    $stmt->close();
    $conn->close();
}
?>
