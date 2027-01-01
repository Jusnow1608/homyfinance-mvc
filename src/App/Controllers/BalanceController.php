<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Expense;
use App\Models\Income;
use App\Services\DateRangeService;
use InvalidArgumentException;

final class BalanceController extends BaseController
{
    public function __construct(
        \Framework\TemplateEngine $view,
        private Income $incomes,
        private Expense $expenses,
        private DateRangeService $dateRanges
    ) {
        parent::__construct($view);
    }

    public function index(): void
    {
        $period = (string) ($_GET['period'] ?? 'current_month');
        if (!in_array($period, ['current_month', 'previous_month', 'current_year', 'custom'], true)) {
            $period = 'current_month';
        }

        try {
            $range = $this->dateRanges->resolve(
                $period,
                isset($_GET['startDate']) ? (string) $_GET['startDate'] : null,
                isset($_GET['endDate']) ? (string) $_GET['endDate'] : null
            );
        } catch (InvalidArgumentException $exception) {
            $this->flash('error', $exception->getMessage());
            redirectTo('/balance');
        }

        $userId = (int) $_SESSION['user_id'];
        $incomeSummary = $this->incomes->summaryByCategory($userId, $range['start'], $range['end']);
        $expenseSummary = $this->expenses->summaryByCategory($userId, $range['start'], $range['end']);
        $totalIncome = array_sum(array_map(static fn(array $row): float => (float) $row['total_amount'], $incomeSummary));
        $totalExpense = array_sum(array_map(static fn(array $row): float => (float) $row['total_amount'], $expenseSummary));

        $this->render('balance.php', [
            'period' => $period,
            'range' => $range,
            'incomeSummary' => $incomeSummary,
            'expenseSummary' => $expenseSummary,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $totalIncome - $totalExpense
        ]);
    }
}
