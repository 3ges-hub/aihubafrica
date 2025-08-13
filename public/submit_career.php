<?php
require_once __DIR__ . '/../vendor/autoload.php';
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$servername = $_ENV['DB_HOST'];
$username   = $_ENV['DB_USERNAME'];
$password   = $_ENV['DB_PASSWORD'];
$dbname     = $_ENV['DB_DATABASE'];

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name   = htmlspecialchars($_POST['full_name']);
    $email       = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone       = htmlspecialchars($_POST['phone']);
    $role_applied = $_POST['role_applied'];
    $message     = htmlspecialchars($_POST['message']);
    $resume_link = filter_var($_POST['resume_link'], FILTER_SANITIZE_URL);

    // Save to DB
    $stmt = $conn->prepare("INSERT INTO career_applications (full_name, email, phone, role_applied, message, resume_link) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $full_name, $email, $phone, $role_applied, $message, $resume_link);
    $stmt->execute();

    // Send email to support
    $subjectToSupport = "New Career Application - $role_applied";
    $bodyToSupport = "
        <h2>New Application for $role_applied</h2>
        <p><strong>Name:</strong> $full_name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Resume:</strong> <a href='$resume_link' target='_blank'>View Resume</a></p>
        <p><strong>Message:</strong><br>$message</p>
    ";
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: AI Hub Africa <no-reply@aihubafrica.com>\r\n";

    mail("support@aihubafrica.com", $subjectToSupport, $bodyToSupport, $headers);

    // Acknowledgment to applicant
    $subjectToApplicant = "Your Application to AI Hub Africa";
    $bodyToApplicant = "
        <p>Dear $full_name,</p>
        <p>Thank you for applying for the <strong>$role_applied</strong> position at AI Hub Africa.</p>
        <p>Our team will review your application and get back to you if you meet the requirements.</p>
        <p>Regards,<br>AI Hub Africa Team</p>
    ";

    mail($email, $subjectToApplicant, $bodyToApplicant, $headers);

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
        <h3>✅ Application Submitted!</h3>
        <p>Thank you, <strong>$full_name</strong>. Your application has been received.</p>
        <p>You will be redirected shortly...</p>
    </div>
    <meta http-equiv='refresh' content='5;url=/'>
    ";

    $stmt->close();
    $conn->close();
}
?>
