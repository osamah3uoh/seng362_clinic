<section>
  <h1>Welcome, <?php echo e(currentUser()); ?></h1>
  <p>You have <?php echo (int)$count; ?> appointment(s) booked.</p>
  <div class="actions">
    <a class="btn" href="index.php?page=appointments">View Appointments</a>
    <a class="btn secondary" href="index.php?page=appointments&action=add">Add Appointment</a>
  </div>
</section>
