<section class="card auth-card">
  <h1>Login</h1>
  <form id="loginForm" method="post" action="index.php?page=login" novalidate>
    <div class="field">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo e(getOld('email')); ?>" maxlength="150" required>
      <span class="field-error" data-for="email"></span>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      <span class="field-error" data-for="password"></span>
    </div>
    <button class="btn" type="submit">Log in</button>
  </form>
  <p class="muted">No account? <a href="index.php?page=register">Register here</a>.</p>
  <p class="muted">Test account: test@clinic.test / test123</p>
</section>
<?php clearOld(); ?>
