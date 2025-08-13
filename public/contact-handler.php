<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = htmlspecialchars(trim($_POST["name"]));
    $email   = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST["subject"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $to = "support@aihubafrica.com"; // 🔁 Replace with your receiving email
        $headers = "From: $name <$email>\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8";

        $fullMessage = "Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message";

        if (mail($to, $subject, $fullMessage, $headers)) {
            echo "✅ Thank you! Your message has been sent successfully.";
        } else {
            echo "❌ Sorry, something went wrong. Please try again later.";
        }
    } else {
        echo "⚠️ Please fill in all required fields.";
    }
} else {
    echo "❌ Invalid request.";
}
