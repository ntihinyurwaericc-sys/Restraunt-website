<?php
require_once __DIR__ . '/includes/db_connect.php';
$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['customer_name'] ?? ''); $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? ''); $message = trim($_POST['message'] ?? '');
  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    $error = 'Please complete all fields and enter a valid email address.';
  } else {
    $stmt = $conn->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    if ($stmt->execute()) { $success = 'Your message has been sent successfully. Thank you for contacting us!'; }
    else { $error = 'Sorry, your message could not be saved. Please try again.'; }
    $stmt->close();
  }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Contact Us | Eric's Kitchen</title><link rel="stylesheet" href="css/style.css"></head>
<body><?php include __DIR__ . '/includes/header.php'; ?><main><section class="page-banner"><p class="eyebrow">WE WOULD LOVE TO HEAR FROM YOU</p><h1>Contact Us</h1><p>Questions, feedback or a special request? Send us a message.</p></section>
<section class="section contact-layout"><div class="contact-details"><p class="eyebrow">GET IN TOUCH</p><h2>Let's talk</h2><div class="contact-item"><strong>Address</strong><p>Kigali, Rwanda</p></div><div class="contact-item"><strong>Telephone</strong><p>+250 788 000 000</p></div><div class="contact-item"><strong>Email</strong><p>hello@ericskitchen.example</p></div><p class="small-note">The contact details above are sample details for this academic project. Replace them with the restaurant's real details if required.</p></div>
<form class="form-card" method="POST" action="contact.php">
<?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?><?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<label>Full name<input type="text" name="customer_name" required maxlength="100" value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>"></label>
<label>Email address<input type="email" name="email" required maxlength="100" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
<label>Subject<input type="text" name="subject" required maxlength="150" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"></label>
<label>Your message<textarea name="message" rows="5" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></label>
<button class="btn" type="submit">Send message</button></form></section></main><?php include __DIR__ . '/includes/footer.php'; ?></body></html>