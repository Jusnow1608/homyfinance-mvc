<?php
$pageTitle = 'Balance';
include __DIR__ . '/partials/header.php';
$balancePositive = $balance >= 0;
?>
<section class="container py-4">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <h1 class="h4 fw-bold mb-0">Balance</h1>
    <form method="get" action="/balance" class="d-flex flex-wrap gap-2 align-items-end bg-white p-3 rounded-3 shadow-sm">
      <div>
        <label for="period" class="form-label fw-bold small">Period</label>
        <select class="form-select form-select-sm" id="period" name="period">
          <option value="current_month" <?= $period === 'current_month' ? 'selected' : ''; ?>>Current Month</option>
          <option value="previous_month" <?= $period === 'previous_month' ? 'selected' : ''; ?>>Previous Month</option>
          <option value="current_year" <?= $period === 'current_year' ? 'selected' : ''; ?>>Current Year</option>
          <option value="custom" <?= $period === 'custom' ? 'selected' : ''; ?>>Custom Period</option>
        </select>
      </div>
      <div>
        <label for="startDate" class="form-label fw-bold small">From</label>
        <input type="date" class="form-control form-control-sm" id="startDate" name="startDate"
          value="<?= e($range['start']); ?>" max="<?= e(date('Y-m-d')); ?>">
      </div>
      <div>
        <label for="endDate" class="form-label fw-bold small">To</label>
        <input type="date" class="form-control form-control-sm" id="endDate" name="endDate"
          value="<?= e($range['end']); ?>" max="<?= e(date('Y-m-d')); ?>">
      </div>
      <button type="submit" class="btn btn-success-custom btn-sm fw-bold">Apply</button>
    </form>
  </div>
  <p class="text-muted small">Showing <?= e($range['start']); ?> to <?= e($range['end']); ?></p>
  <div class="row g-4 mb-4">
    <div class="col-12 col-lg-6">
      <article class="card border-0 shadow-sm rounded-4 p-3 h-100">
        <h2 class="h5 fw-bold text-success-custom">Incomes</h2>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead><tr><th>Category</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
              <?php if ($incomeSummary === []): ?>
                <tr><td colspan="2" class="text-center text-muted">No incomes found for this period.</td></tr>
              <?php endif; ?>
              <?php foreach ($incomeSummary as $item): ?>
                <tr><td><?= e($item['category_name']); ?></td>
                  <td class="text-end fw-bold"><?= e(number_format((float) $item['total_amount'], 2)); ?> PLN</td></tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot><tr class="fw-bold"><th>Total Income</th><td class="text-end"><?= e(number_format($totalIncome, 2)); ?> PLN</td></tr></tfoot>
          </table>
        </div>
      </article>
    </div>
    <div class="col-12 col-lg-6">
      <article class="card border-0 shadow-sm rounded-4 p-3 h-100">
        <h2 class="h5 fw-bold text-expense-custom">Expenses</h2>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead><tr><th>Category</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
              <?php if ($expenseSummary === []): ?>
                <tr><td colspan="2" class="text-center text-muted">No expenses found for this period.</td></tr>
              <?php endif; ?>
              <?php foreach ($expenseSummary as $item): ?>
                <tr><td><?= e($item['category_name']); ?></td>
                  <td class="text-end fw-bold"><?= e(number_format((float) $item['total_amount'], 2)); ?> PLN</td></tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot><tr class="fw-bold"><th>Total Expenses</th><td class="text-end"><?= e(number_format($totalExpense, 2)); ?> PLN</td></tr></tfoot>
          </table>
        </div>
      </article>
    </div>
  </div>
  <article class="card border-0 shadow-sm rounded-4 p-4 text-center mb-4">
    <h2 class="h5 text-muted fw-bold">Total Financial Balance</h2>
    <p class="fs-2 fw-bold <?= $balancePositive ? 'text-success-custom' : 'text-expense-custom'; ?>">
      <?= $balancePositive ? '+' : '-'; ?><?= e(number_format(abs($balance), 2)); ?> PLN
    </p>
    <p class="mb-0"><?= $balancePositive ? 'Your income is higher than your expenses for this period.' : 'Your expenses exceeded your income for this period.'; ?></p>
  </article>
  <div class="row g-4">
    <div class="col-lg-6"><article class="card border-0 shadow-sm rounded-4 p-3">
      <h2 class="h5 fw-bold">Income Distribution</h2><div class="chart-container"><canvas id="incomeChart"></canvas></div>
    </article></div>
    <div class="col-lg-6"><article class="card border-0 shadow-sm rounded-4 p-3">
      <h2 class="h5 fw-bold">Expense Distribution</h2><div class="chart-container"><canvas id="expenseChart"></canvas></div>
    </article></div>
  </div>
</section>
<script>
const incomeChartLabels = <?= json_encode(array_column($incomeSummary, 'category_name'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
const incomeChartData = <?= json_encode(array_map('floatval', array_column($incomeSummary, 'total_amount'))); ?>;
const expenseChartLabels = <?= json_encode(array_column($expenseSummary, 'category_name'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
const expenseChartData = <?= json_encode(array_map('floatval', array_column($expenseSummary, 'total_amount'))); ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js" defer></script>
<script src="/js/balance.js" defer></script>
<?php include __DIR__ . '/partials/footer.php'; ?>
