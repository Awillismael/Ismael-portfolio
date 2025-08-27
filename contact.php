### 📄 contact.php
```php
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$message = htmlspecialchars($_POST['message']);


$to = "awillyismael@gmail.com";
$subject = "Portfolio Contact Form Submission";
$body = "Name: $name\nEmail: $email\nMessage:\n$message";
$headers = "From: $email";


if (mail($to, $subject, $body, $headers)) {
$success = "Message sent successfully!";
} else {
$error = "Failed to send message.";
}
}
?>
<?php include 'header.php'; ?>
<section class="contact">
<h2>Contact Me</h2>
<?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST" action="">
<input type="text" name="name" placeholder="Your Name" required>
<input type="email" name="email" placeholder="Your Email" required>
<textarea name="message" placeholder="Your Message" required></textarea>
<button type="submit" class="btn">Send Message</button>
</form>
<div class="contact-info">
<p>Email: awillyismael@gmail.com</p>
<p>Phone/WhatsApp: +254 114 021702</p>
</div>
</section>
<?php include 'footer.php'; ?>
```