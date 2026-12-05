<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Book and manage clinic appointments online with a doctor, date, time and reason for your visit.">
<title><?php echo e($title); ?> - Clinic Booking</title>
<link rel="icon" href="data:,">
<link rel="stylesheet" href="css/style.css">
<script src="js/validation.js" defer></script>
</head>
<body>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="index.php">Clinic Booking</a>
    <nav aria-label="Main navigation">
      <a href="index.php">Home</a>
      <?php if (isLoggedIn()): ?>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=appointments">Appointments</a>
        <a href="index.php?page=appointments&action=add">Add Appointment</a>
        <a href="index.php?page=logout">Logout (<?php echo e(currentUser()); ?>)</a>
      <?php else: ?>
        <a href="index.php?page=login">Login</a>
        <a href="index.php?page=register">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="wrap">
<?php
$flash = getFlash();
if ($flash):
?>
  <div class="flash <?php echo e($flash['type']); ?>" role="status"><?php echo e($flash['message']); ?></div>
<?php
endif;
$errors = getErrors();
if (!empty($errors)):
?>
  <div class="flash error" role="alert">
    <ul>
    <?php foreach ($errors as $error): ?>
      <li><?php echo e($error); ?></li>
    <?php endforeach; ?>
    </ul>
  </div>
<?php
endif;
?>
