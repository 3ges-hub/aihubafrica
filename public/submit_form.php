<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $phone = htmlspecialchars($_POST['phone']);
  $service = htmlspecialchars($_POST['service']);
  $message = htmlspecialchars($_POST['message']);

  // Example: send as email (adjust as needed)
  $to = "support@aihubafrica.com";
  $subject = "Quote Request from $name";
  $body = "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\nMessage:\n$message";

  mail($to, $subject, $body);

  header("Location: thank-you.html");
  exit;
}
?>
