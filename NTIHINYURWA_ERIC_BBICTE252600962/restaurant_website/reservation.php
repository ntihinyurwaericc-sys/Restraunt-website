<?php
require_once __DIR__ . '/includes/db_connect.php';
$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['customer_name'] ?? ''); $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? ''); $date = $_POST['reservation_date'] ?? '';
  $time = $_POST['reservation_time'] ?? ''; $guests = (int)($_POST['guests'] ?? 0);
  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $date === '' || $time === '' || $guests < 1 || $guests > 30) {
    $error = 'Please complete all fields correctly. Guests must be between 1 and 30.';
  } elseif ($date < date('Y-m-d')) {
    $error = 'Please choose today or a future date.';
  } else {
    $stmt = $conn->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $name, $email, $phone, $date, $time, $guests);
    if ($stmt->execute()) { $success = 'Thank you! Your reservation request has been received.'; }
    else { $error = 'Sorry, we could not save your reservation. Please try again.'; }
    $stmt->close();
  }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Reserve a Table | Eric's Kitchen</title><link rel="stylesheet" href="css/style.css"><script src="js/script.js" defer></script></head>
<body><?php include __DIR__ . '/includes/header.php'; ?><main><section class="page-banner"><p class="eyebrow">PLAN YOUR VISIT</p><h1>Reserve a Table</h1><p>Tell us when you would like to visit.</p></section>
<section class="section form-section"><div class="form-intro"><p class="eyebrow">A SEAT IS WAITING</p><h2>Book your dining experience</h2><p>Complete the form and we will receive your reservation request.</p><p class="small-note">For this student project, reservations are stored in the local MySQL database.</p></div>
<form class="form-card" method="POST" action="reservation.php" id="reservationForm">
<?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?><?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<label>Full name<input type="text" name="customer_name" required maxlength="100" value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>"></label>
<label>Email address<input type="email" name="email" required maxlength="100" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
<label>Telephone number<input type="tel" name="phone" required maxlength="20" placeholder="+250 7XX XXX XXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"></label>
<div class="form-row"><label>Reservation date<input type="date" name="reservation_date" min="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($_POST['reservation_date'] ?? '') ?>"></label><label>Reservation time<input type="time" name="reservation_time" required value="<?= htmlspecialchars($_POST['reservation_time'] ?? '') ?>"></label></div>
<label>Number of guests<input type="number" name="guests" min="1" max="30" required value="<?= htmlspecialchars($_POST['guests'] ?? '2') ?>"></label>
<button class="btn" type="submit">Send reservation</button></form></section></main><?php include __DIR__ . '/includes/footer.php'; ?></body></html>