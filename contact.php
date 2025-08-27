<?php
// ========================================
// Contact form handler (simple PHP mail)
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $name    = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email   = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $service = isset($_POST['service']) ? htmlspecialchars(trim($_POST['service'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // TODO: Put your destination email here
    $to = "your-email@example.com";

    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        $status = "error";
        $feedback = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = "error";
        $feedback = "Please enter a valid email address.";
    } else {
        $subject = "New Request from SMM Pro Website";
        $body  = "Name: $name\n";
        $body .= "Email: $email\n";
        $body .= "Service: $service\n\n";
        $body .= "Message:\n$message\n";
        $headers  = "From: no-reply@smm-pro.local\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (@mail($to, $subject, $body, $headers)) {
            $status = "success";
            $feedback = "Your message has been sent successfully. We will contact you soon.";
        } else {
            $status = "error";
            $feedback = "Sending failed on the server. Please try again later or contact us directly.";
        }
    }
} else {
    $status = "error";
    $feedback = "Invalid request method.";
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Status</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f7f7f7; margin: 0; }
    .wrap { max-width: 560px; margin: 60px auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.08); }
    h1 { margin: 0 0 10px; }
    .ok { color: #1e7e34; }
    .err { color: #c82333; }
    a.btn { display: inline-block; margin-top: 16px; padding: 10px 16px; background: #667eea; color: #fff; text-decoration: none; border-radius: 8px; }
    a.btn:hover { background: #5567d6; }
  </style>
</head>
<body>
  <div class="wrap">
    <?php if ($status === "success"): ?>
      <h1 class="ok">Thank you!</h1>
      <p><?php echo $feedback; ?></p>
    <?php else: ?>
      <h1 class="err">Oops!</h1>
      <p><?php echo $feedback; ?></p>
    <?php endif; ?>
    <a class="btn" href="index.html">Back to Home</a>
  </div>
</body>
</html>
