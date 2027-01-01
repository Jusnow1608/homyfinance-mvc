<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Manage your household budget with HomyFinance.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
  <link rel="stylesheet" href="/css/style.css">
  <title>HomyFinance - <?= e($pageTitle ?? 'Home'); ?></title>
</head>
<body class="body-custom d-flex flex-column min-vh-100">
<header class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
  <div class="container d-flex align-items-center justify-content-between">
    <a class="navbar-brand d-flex align-items-center my-1" href="<?= !empty($_SESSION['user_id']) ? '/' : '/login'; ?>">
      <span class="fs-4 fw-bold text-dark">Homy<span class="text-success-custom">Finance</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <nav class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto navbar-custom align-items-lg-center">
        <?php if (!empty($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link px-3" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="/expense">Add Expense</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="/income">Add Income</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="/balance">View Balance</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="/settings">Settings</a></li>
          <li class="nav-item">
            <form action="/logout" method="post">
              <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
              <button type="submit" class="nav-link px-3 border-0 bg-transparent">Logout</button>
            </form>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link px-3" href="/register">Register</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="/login">Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>
<?php if (!empty($flash['error']) || !empty($flash['success'])): ?>
  <div class="container mt-3">
    <?php if (!empty($flash['error'])): ?>
      <div class="alert alert-danger" role="alert"><?= e($flash['error']); ?></div>
    <?php endif; ?>
    <?php if (!empty($flash['success'])): ?>
      <div class="alert alert-success" role="alert"><?= e($flash['success']); ?></div>
    <?php endif; ?>
  </div>
<?php endif; ?>
<main class="flex-grow-1">
