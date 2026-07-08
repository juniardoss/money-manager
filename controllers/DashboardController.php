<?php
require_once BASE_PATH . '/models/Income.php';
require_once BASE_PATH . '/models/Expense.php';

class DashboardController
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
        $userId = scope_user_id(); // null jika admin (lihat semua data)
        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $year = (int) date('Y');

        $totalIncome = $this->income->totalAmount($userId);
        $totalExpense = $this->expense->totalAmount($userId);
        $balance = $totalIncome - $totalExpense;

        $totalTransactions = $this->income->countTransactions($userId) + $this->expense->countTransactions($userId);

        $todayIncome = $this->income->totalAmount($userId, $today, $today);
        $todayExpense = $this->expense->totalAmount($userId, $today, $today);
        $todayCount = $this->income->countTransactions($userId, $today, $today)
                    + $this->expense->countTransactions($userId, $today, $today);

        $monthIncome = $this->income->totalAmount($userId, $monthStart, $monthEnd);
        $monthExpense = $this->expense->totalAmount($userId, $monthStart, $monthEnd);
        $monthCount = $this->income->countTransactions($userId, $monthStart, $monthEnd)
                    + $this->expense->countTransactions($userId, $monthStart, $monthEnd);

        // Perbandingan dengan bulan lalu, untuk indikator tren naik/turun
        $lastMonthStart = date('Y-m-01', strtotime('-1 month'));
        $lastMonthEnd = date('Y-m-t', strtotime('-1 month'));
        $lastMonthIncome = $this->income->totalAmount($userId, $lastMonthStart, $lastMonthEnd);
        $lastMonthExpense = $this->expense->totalAmount($userId, $lastMonthStart, $lastMonthEnd);
        $lastMonthBalance = $lastMonthIncome - $lastMonthExpense;
        $currentBalance = $monthIncome - $monthExpense;

        $incomeTrend = $lastMonthIncome > 0 ? round((($monthIncome - $lastMonthIncome) / $lastMonthIncome) * 100, 1) : null;
        $expenseTrend = $lastMonthExpense > 0 ? round((($monthExpense - $lastMonthExpense) / $lastMonthExpense) * 100, 1) : null;
        $balanceTrend = $lastMonthBalance != 0 ? round((($currentBalance - $lastMonthBalance) / abs($lastMonthBalance)) * 100, 1) : null;

        $avgIncome = $this->income->averageAmount($userId, $monthStart, $monthEnd);
        $avgExpense = $this->expense->averageAmount($userId, $monthStart, $monthEnd);

        $largestIncome = $this->income->largest($userId, $monthStart, $monthEnd);
        $largestExpense = $this->expense->largest($userId, $monthStart, $monthEnd);

        $incomePercentage = ($totalIncome + $totalExpense) > 0
            ? round($totalIncome / ($totalIncome + $totalExpense) * 100, 1) : 0;
        $expensePercentage = ($totalIncome + $totalExpense) > 0
            ? round(100 - $incomePercentage, 1) : 0;

        // Grafik cash flow 12 bulan berjalan
        $incomeMonthly = $this->income->monthlyTotals($userId, $year);
        $expenseMonthly = $this->expense->monthlyTotals($userId, $year);

        // Transaksi terbaru gabungan (uang masuk & keluar), diurutkan berdasarkan waktu dibuat
        $recentIncome = array_map(fn($r) => $r + ['flow' => 'income'], $this->income->recent($userId, 5));
        $recentExpense = array_map(fn($r) => $r + ['flow' => 'expense'], $this->expense->recent($userId, 5));
        $recentTransactions = array_merge($recentIncome, $recentExpense);
        usort($recentTransactions, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
        $recentTransactions = array_slice($recentTransactions, 0, 8);

        // Kategori pengeluaran terbanyak bulan ini
        $topCategories = $this->expense->totalsByCategory($userId, $monthStart, $monthEnd);
        $topCategory = $topCategories[0] ?? null;

        $pageTitle = 'Dashboard';
        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . '/views/dashboard/index.php';
        require BASE_PATH . '/includes/footer.php';
    }
}
