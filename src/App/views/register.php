<?php $pageTitle = 'Register'; include __DIR__ . '/partials/header.php'; ?>
<section class="d-flex align-items-center py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
          <div class="card-body">
            <h1 class="h2 fw-bold text-center mb-2">Create an account</h1>
            <p class="text-muted text-center mb-4">Start managing your household budget today!</p>
            <form method="post" action="/register">
              <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
              <label for="username" class="form-label-custom">Name</label>
              <input type="text" class="form-control form-control-custom mb-3" name="username" id="username"
                autocomplete="name" value="<?= e($old['username'] ?? ''); ?>" required>
              <label for="email" class="form-label-custom">Email address</label>
              <input type="email" class="form-control form-control-custom mb-3" name="email" id="email"
                autocomplete="email" value="<?= e($old['email'] ?? ''); ?>" required>
              <label for="password" class="form-label-custom">Password</label>
              <input type="password" class="form-control form-control-custom mb-2" name="password" id="password"
                autocomplete="new-password" required>
              <small class="text-muted d-block mb-3">Use 8-72 characters with lowercase, uppercase, a number, and a special character.</small>
              <button type="submit" class="btn btn-success-custom btn-lg w-100 fw-bold mb-3">Continue</button>
            </form>
            <div class="text-center"><span class="text-muted">Already have an account?</span>
              <a href="/login" class="text-success-custom fw-bold">Log In</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
