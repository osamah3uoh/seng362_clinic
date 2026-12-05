<?php
$patientName = oldOr('patient_name', $appointment['patient_name']);
$patientEmail = oldOr('patient_email', $appointment['patient_email']);
$doctorId = (int)oldOr('doctor_id', $appointment['doctor_id']);
$apptDate = oldOr('appointment_date', $appointment['appointment_date']);
$apptTime = oldOr('appointment_time', $appointment['appointment_time']);
$reason = oldOr('reason', $appointment['reason']);
$status = oldOr('status', $appointment['status']);
?>
<section class="card">
  <h1>Edit Appointment</h1>
  <form id="appointmentForm" method="post" action="index.php?page=appointments&action=update" novalidate>
    <input type="hidden" name="id" value="<?php echo (int)$appointment['id']; ?>">
    <div class="field">
      <label for="patient_name">Patient name</label>
      <input type="text" id="patient_name" name="patient_name" value="<?php echo e($patientName); ?>" maxlength="100" required>
      <span class="field-error" data-for="patient_name"></span>
    </div>
    <div class="field">
      <label for="patient_email">Patient email</label>
      <input type="email" id="patient_email" name="patient_email" value="<?php echo e($patientEmail); ?>" maxlength="150" required>
      <span class="field-error" data-for="patient_email"></span>
    </div>
    <div class="field">
      <label for="doctor_id">Doctor</label>
      <select id="doctor_id" name="doctor_id" required>
        <option value="0">Choose a doctor</option>
        <?php foreach ($doctors as $doctor): ?>
          <option value="<?php echo (int)$doctor['id']; ?>" <?php echo $doctorId === (int)$doctor['id'] ? 'selected' : ''; ?>>
            <?php echo e($doctor['name']); ?> - <?php echo e($doctor['specialty']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <span class="field-error" data-for="doctor_id"></span>
    </div>
    <div class="field-row">
      <div class="field">
        <label for="appointment_date">Date</label>
        <input type="date" id="appointment_date" name="appointment_date" value="<?php echo e($apptDate); ?>" min="<?php echo date('Y-m-d'); ?>" required>
        <span class="field-error" data-for="appointment_date"></span>
      </div>
      <div class="field">
        <label for="appointment_time">Time</label>
        <input type="time" id="appointment_time" name="appointment_time" value="<?php echo e($apptTime); ?>" required>
        <span class="field-error" data-for="appointment_time"></span>
      </div>
    </div>
    <div class="field">
      <label for="reason">Reason for visit</label>
      <textarea id="reason" name="reason" rows="3" maxlength="255" required><?php echo e($reason); ?></textarea>
      <span class="field-error" data-for="reason"></span>
    </div>
    <div class="field">
      <label for="status">Status</label>
      <select id="status" name="status">
        <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
        <option value="confirmed" <?php echo $status === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
        <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
      </select>
    </div>
    <div class="actions">
      <button class="btn" type="submit">Update Appointment</button>
      <a class="btn secondary" href="index.php?page=appointments">Cancel</a>
    </div>
  </form>
</section>
<?php clearOld(); ?>
