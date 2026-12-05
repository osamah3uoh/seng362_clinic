<?php
$doctorName = "";
foreach ($doctors as $doctor) {
    if ((int)$doctor['id'] === (int)$appointment['doctor_id']) {
        $doctorName = $doctor['name'];
    }
}
?>
<section class="card">
  <h1>Delete Appointment</h1>
  <p>Are you sure you want to delete this appointment?</p>
  <p><strong><?php echo e($doctorName); ?></strong> - <?php echo e($appointment['appointment_date']); ?> at <?php echo e($appointment['appointment_time']); ?></p>
  <p class="muted"><?php echo e($appointment['reason']); ?></p>
  <form method="post" action="index.php?page=appointments&action=destroy">
    <input type="hidden" name="id" value="<?php echo (int)$appointment['id']; ?>">
    <div class="actions">
      <button class="btn danger" type="submit">Yes, delete</button>
      <a class="btn secondary" href="index.php?page=appointments">Cancel</a>
    </div>
  </form>
</section>
