<?php $pageTitle = 'Login'; include __DIR__ . '/partials/header.php'; ?>
<section class="d-flex align-items-center py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
          <div class="card-body">
            <h1 class="h2 fw-bold text-center mb-2">Log In</h1>
            <p class="text-muted text-center mb-4">Log in to your HomyFinance account!</p>
            <form method="post" action="/login">
              <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
              <label for="email" class="form-label-custom">Email address</label>
              <input type="email" class="form-control form-control-custom mb-3" name="email" id="email"
                autocomplete="username" value="<?= e($old['email'] ?? ''); ?>" required>
              <label for="password" class="form-label-custom">Password</label>
              <input type="password" class="form-control form-control-custom mb-3" name="password" id="password"
                autocomplete="current-password" required>
              <button type="submit" class="btn btn-success-custom btn-lg w-100 fw-bold mb-3">Log In</button>
            </form>
            <div class="text-center"><span class="text-muted">Don't have an account?</span>
              <a href="/register" class="text-success-custom fw-bold">Sign Up</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
