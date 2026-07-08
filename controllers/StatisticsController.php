<?php
require_once BASE_PATH . '/models/Income.php';
require_once BASE_PATH . '/models/Expense.php';

class StatisticsController
{
    private Income $income;
    private Expense $expense;

    public function __construct()
    {
        $this->income = new Income();
        $this->expense = new Expense();
    }

    public function index(): void
    {
        $userId = scope_user_id();
        $year = (int) ($_GET['year'] ?? date('Y'));
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        $incomeMonthly = $this->income->monthlyTotals($userId, $year);
        $expenseMonthly = $this->expense->monthlyTotals($userId, $year);

        $incomeYearly = $this->income->yearlyTotals($userId, $year - 4, $year);
        $expenseYearly = $this->expense->yearlyTotals($userId, $year - 4, $year);

        $incomeByCategory = $this->income->totalsByCategory($userId, $monthStart, $monthEnd);
        $expenseByCategory = $this->expense->totalsByCategory($userId, $monthStart, $monthEnd);

        $largestExpense = $this->expense->largest($userId, $monthStart, $monthEnd);
        $largestIncome = $this->income->largest($userId, $monthStart, $monthEnd);

        $totalIncomeAll = array_sum($incomeYearly);
        $totalExpenseAll = array_sum($expenseYearly);

        $pageTitle = 'Statistik';
        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . '/views/statistics/index.php';
        require BASE_PATH . '/includes/footer.php';
    }
}
