<section class="card auth-card">
  <h1>Create Account</h1>
  <form id="registerForm" method="post" action="index.php?page=register" novalidate>
    <div class="field">
      <label for="name">Full name</label>
      <input type="text" id="name" name="name" value="<?php echo e(getOld('name')); ?>" maxlength="100" required>
      <span class="field-error" data-for="name"></span>
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo e(getOld('email')); ?>" maxlength="150" required>
      <span class="field-error" data-for="email"></span>
    </div>
    <div class="field">
      <label for="password">Password (at least 6 characters)</label>
      <input type="password" id="password" name="password" required>
      <span class="field-error" data-for="password"></span>
    </div>
    <div class="field">
      <label for="confirm_password">Confirm password</label>
      <input type="password" id="confirm_password" name="confirm_password" required>
      <span class="field-error" data-for="confirm_password"></span>
    </div>
    <button class="btn" type="submit">Register</button>
  </form>
  <p class="muted">Already have an account? <a href="index.php?page=login">Log in here</a>.</p>
</section>
<?php clearOld(); ?>
