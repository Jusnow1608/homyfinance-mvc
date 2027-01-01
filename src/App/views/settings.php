<?php $pageTitle = 'Settings'; include __DIR__ . '/partials/header.php'; ?>
<section class="container py-4">
  <h1 class="h4 fw-bold mb-4">Settings</h1>
  <div class="row g-4">
    <div class="col-lg-6">
      <article class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h2 class="h5 fw-bold">Profile</h2>
        <form method="post" action="/settings/profile">
          <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
          <label for="username" class="form-label">Name</label>
          <input class="form-control mb-3" id="username" name="username" maxlength="50" value="<?= e($profile['username']); ?>" required>
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control mb-3" id="email" name="email" maxlength="100" value="<?= e($profile['email']); ?>" required>
          <button class="btn btn-success-custom fw-bold" type="submit">Save Profile</button>
        </form>
      </article>
      <article class="card border-0 shadow-sm rounded-4 p-4">
        <h2 class="h5 fw-bold">Change Password</h2>
        <form method="post" action="/settings/password">
          <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
          <label for="current_password" class="form-label">Current password</label>
          <input type="password" class="form-control mb-3" id="current_password" name="current_password" autocomplete="current-password" required>
          <label for="new_password" class="form-label">New password</label>
          <input type="password" class="form-control mb-3" id="new_password" name="new_password" autocomplete="new-password" required>
          <label for="confirm_password" class="form-label">Confirm new password</label>
          <input type="password" class="form-control mb-3" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
          <button class="btn btn-success-custom fw-bold" type="submit">Change Password</button>
        </form>
      </article>
    </div>
    <div class="col-lg-6">
      <?php
      $dictionaries = [
          ['type' => 'income-category', 'title' => 'Income Categories', 'items' => $incomeCategories],
          ['type' => 'expense-category', 'title' => 'Expense Categories', 'items' => $expenseCategories],
          ['type' => 'payment-method', 'title' => 'Payment Methods', 'items' => $paymentMethods]
      ];
      ?>
      <?php foreach ($dictionaries as $dictionary): ?>
        <article class="card border-0 shadow-sm rounded-4 p-4 mb-4">
          <h2 class="h5 fw-bold"><?= e($dictionary['title']); ?></h2>
          <form method="post" action="/settings/<?= e($dictionary['type']); ?>/create" class="d-flex gap-2 mb-3">
            <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
            <input class="form-control" name="name" maxlength="50" placeholder="New name" required>
            <button type="submit" class="btn btn-success-custom text-nowrap">Add</button>
          </form>
          <?php foreach ($dictionary['items'] as $item): ?>
            <div class="border-top py-2">
              <div class="d-flex justify-content-between align-items-center gap-2">
                <span><?= e($item['name']); ?></span>
                <div class="d-flex gap-2">
                    <form method="post" action="/settings/<?= e($dictionary['type']); ?>/<?= (int) $item['id']; ?>/rename" class="d-flex gap-1">
                      <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
                      <input class="form-control form-control-sm" name="name" maxlength="50" aria-label="New name for <?= e($item['name']); ?>" required>
                      <button type="submit" class="btn btn-sm btn-outline-secondary">Rename</button>
                    </form>
                  <form method="post" action="/settings/<?= e($dictionary['type']); ?>/<?= (int) $item['id']; ?>/deactivate">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
