<?php
$pageTitle = 'Expense';
$editing = is_array($expense);
$formValues = $old ?: ($expense ?? []);
$selectedCategory = (string) ($formValues['category_id'] ?? $formValues['expense_category_id'] ?? '');
$selectedPayment = (string) ($formValues['payment_method_id'] ?? '');
include __DIR__ . '/partials/header.php';
?>
<section class="container py-4">
  <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4">
    <div class="card-body">
      <h1 class="h4 fw-bold text-center mb-4"><?= $editing ? 'Edit Expense' : 'Add Expense'; ?></h1>
      <form method="post" action="<?= $editing ? '/expense/' . (int) $expense['expense_id'] . '/edit' : '/expense'; ?>">
        <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="amount" class="form-label fw-bold">Amount</label>
            <div class="input-group">
              <input type="number" step="0.01" min="0.01" class="form-control form-control-custom" name="amount"
                id="amount" value="<?= e($formValues['amount'] ?? ''); ?>" required>
              <span class="input-group-text">PLN</span>
            </div>
          </div>
          <div class="col-md-6">
            <label for="expense_date" class="form-label fw-bold">Date</label>
            <input type="date" class="form-control form-control-custom" name="expense_date" id="expense_date"
              value="<?= e($formValues['expense_date'] ?? date('Y-m-d')); ?>" required>
          </div>
          <div class="col-md-6">
            <label for="payment_method_id" class="form-label fw-bold">Payment Method</label>
            <select class="form-select form-control-custom" name="payment_method_id" id="payment_method_id" required>
              <option value="">Select a payment method</option>
              <?php foreach ($paymentMethods as $method): ?>
                <option value="<?= (int) $method['id']; ?>" <?= (string) $method['id'] === $selectedPayment ? 'selected' : ''; ?>>
                  <?= e($method['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label for="category_id" class="form-label fw-bold">Category</label>
            <select class="form-select form-control-custom" name="category_id" id="category_id" required>
              <option value="">Select a category</option>
              <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id']; ?>" <?= (string) $category['id'] === $selectedCategory ? 'selected' : ''; ?>>
                  <?= e($category['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <label for="comment" class="form-label fw-bold">Comment (optional)</label>
            <textarea class="form-control form-control-custom" name="comment" id="comment" maxlength="50" rows="2"><?= e($formValues['comment'] ?? $formValues['expense_comment'] ?? ''); ?></textarea>
          </div>
          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-danger-custom fw-bold"><?= $editing ? 'Save Expense' : 'Add Expense'; ?></button>
            <?php if ($editing): ?><a href="/expense" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
          </div>
        </div>
      </form>
    </div>
  </div>
  <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mt-4">
    <h2 class="h5 fw-bold mb-3">Recent Expenses</h2>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead><tr><th>Date</th><th>Category</th><th>Payment</th><th>Comment</th><th class="text-end">Amount</th><th></th></tr></thead>
        <tbody>
        <?php if ($transactions === []): ?>
          <tr><td colspan="6" class="text-center text-muted">No expenses recorded yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($transactions as $transaction): ?>
          <tr>
            <td><?= e($transaction['expense_date']); ?></td>
            <td><?= e($transaction['expense_category_name']); ?></td>
            <td><?= e($transaction['payment_method_name']); ?></td>
            <td><?= e($transaction['expense_comment']); ?></td>
            <td class="text-end"><?= e(number_format((float) $transaction['amount'], 2)); ?> PLN</td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-secondary" href="/expense/<?= (int) $transaction['expense_id']; ?>/edit">Edit</a>
              <form class="d-inline" method="post" action="/expense/<?= (int) $transaction['expense_id']; ?>/delete">
                <input type="hidden" name="csrf_token" value="<?= e($csrf); ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<script src="/js/date.js" defer></script>
<?php include __DIR__ . '/partials/footer.php'; ?>
