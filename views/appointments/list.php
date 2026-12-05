<section>
  <div class="section-head">
    <h1>My Appointments</h1>
    <a class="btn" href="index.php?page=appointments&action=add">Add Appointment</a>
  </div>
  <?php if (empty($appointments)): ?>
    <p class="muted">No appointments yet.</p>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Doctor</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php foreach ($appointments as $a): ?>
        <tr>
          <td><?php echo e($a['doctor_name']); ?><br><small><?php echo e($a['specialty']); ?></small></td>
          <td><?php echo e($a['appointment_date']); ?></td>
          <td><?php echo e($a['appointment_time']); ?></td>
          <td><?php echo e($a['reason']); ?></td>
          <td><?php echo e($a['status']); ?></td>
          <td class="row-actions">
            <a href="index.php?page=appointments&action=edit&id=<?php echo (int)$a['id']; ?>">Edit</a>
            <a href="index.php?page=appointments&action=delete&id=<?php echo (int)$a['id']; ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
