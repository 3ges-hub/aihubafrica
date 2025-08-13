<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Database connection from .env
$servername = $_ENV['DB_HOST'];
$username   = $_ENV['DB_USERNAME'];
$password   = $_ENV['DB_PASSWORD'];
$dbname     = $_ENV['DB_DATABASE'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $agree = isset($_POST['agree']) ? $_POST['agree'] : null;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<div style='color: red; font-weight: bold;'>Invalid email format!</div>";
        exit;
    }

    if (!$agree) {
        echo "<div style='color: red; font-weight: bold;'>You must agree to the terms and privacy policy.</div>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        // Styled HTML email
        $subject = "🎉 Welcome to AI Hub Africa!";
        $message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; background-color: #f8f9fa; color: #333; }
                    .container { max-width: 600px; margin: 20px auto; padding: 20px; background-color: #fff; border-radius: 8px; border: 1px solid #ddd; }
                    h2 { color: #0b3d91; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <h2>Thank You for Subscribing!</h2>
                    <p>Hello,</p>
                    <p>We appreciate your interest in <strong>AI Hub Africa</strong>. You're now subscribed to our newsletter and will start receiving updates about business automation, startup support, and tech innovation across Africa.</p>
                    <p>Stay tuned!</p>
                    <p>Warm regards,<br>The AI Hub Africa Team</p>
                </div>
            </body>
            </html>
        ";

        // Send HTML email
        $headers  = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: AI Hub Africa <support@aihubafrica.com>";

        mail($email, $subject, $message, $headers);

        // Display success message and redirect
        echo "
        <div style='
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background-color: #e6f7ff;
            border: 2px solid #91d5ff;
            color: #003a8c;
            border-radius: 10px;
            text-align: center;
            font-family: Arial, sans-serif;
        '>
            <h3>✅ Subscription Successful!</h3>
            <p>Thank you for subscribing. You’ll receive updates in your inbox shortly.</p>
            <p>You will be redirected shortly...</p>
        </div>
        <meta http-equiv='refresh' content='5;url=/'>
        ";
    } else {
        echo "<div style='color: red; font-weight: bold;'>There was an error with your subscription. Please try again later.</div>";
    }

    $stmt->close();
    $conn->close();
}
?>
