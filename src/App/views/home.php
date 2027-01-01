<?php $pageTitle = 'Home'; include __DIR__ . '/partials/header.php'; ?>
<section class="container-xxl px-3 py-5 text-center">
  <header class="my-3">
    <h1 class="display-6 fw-bold text-body-emphasis">Welcome, <?= e($userName); ?>!</h1>
    <p class="h6 text-muted mb-4">Your personal home budget management center.</p>
  </header>
  <div class="row g-3 justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">
      <article class="card card-expense h-100 shadow-sm rounded-4 p-4">
        <h2 class="h5 fw-bold">Expense</h2>
        <p class="text-muted">Record a household expense.</p>
        <a href="/expense" class="btn btn-danger-custom w-100 mt-auto fw-bold">Add Expense</a>
      </article>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
      <article class="card card-income h-100 shadow-sm rounded-4 p-4">
        <h2 class="h5 fw-bold">Income</h2>
        <p class="text-muted">Record money received.</p>
        <a href="/income" class="btn btn-success-custom w-100 mt-auto fw-bold">Add Income</a>
      </article>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
      <article class="card card-balance h-100 shadow-sm rounded-4 p-4">
        <h2 class="h5 fw-bold">Balance</h2>
        <p class="text-muted">Review summaries and charts.</p>
        <a href="/balance" class="btn btn-outline-custom w-100 mt-auto fw-bold">View Balance</a>
      </article>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
