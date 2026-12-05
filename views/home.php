<section class="hero">
  <h1>Clinic Appointment Booking</h1>
  <p>Book and manage your clinic appointments online.</p>
  <div class="actions">
    <?php if (isLoggedIn()): ?>
      <a class="btn" href="index.php?page=appointments">My Appointments</a>
      <a class="btn secondary" href="index.php?page=appointments&action=add">Book an Appointment</a>
    <?php else: ?>
      <a class="btn" href="index.php?page=login">Login</a>
      <a class="btn secondary" href="index.php?page=register">Create Account</a>
    <?php endif; ?>
  </div>
</section>
