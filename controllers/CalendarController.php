<?php
require_once BASE_PATH . '/models/Income.php';
require_once BASE_PATH . '/models/Expense.php';

/** Kalender Transaksi: ringkasan uang masuk/keluar per hari dalam satu bulan. */
class CalendarController
{
    public function index(): void
    {
        $userId = scope_user_id();
        $month = (int) ($_GET['month'] ?? date('n'));
        $year = (int) ($_GET['year'] ?? date('Y'));

        $income = new Income();
        $expense = new Expense();

        $from = sprintf('%04d-%02d-01', $year, $month);
        $to = date('Y-m-t', strtotime($from));

        $dailyTotals = [];
        foreach ($income->all($userId, ['date_from' => $from, 'date_to' => $to]) as $row) {
            $d = (int) date('j', strtotime($row['transaction_date']));
            $dailyTotals[$d]['income'] = ($dailyTotals[$d]['income'] ?? 0) + (float) $row['amount'];
        }
        foreach ($expense->all($userId, ['date_from' => $from, 'date_to' => $to]) as $row) {
            $d = (int) date('j', strtotime($row['transaction_date']));
            $dailyTotals[$d]['expense'] = ($dailyTotals[$d]['expense'] ?? 0) + (float) $row['amount'];
        }

        $daysInMonth = (int) date('t', strtotime($from));
        $firstDayOfWeek = (int) date('N', strtotime($from)); // 1 (Senin) - 7 (Minggu)

        $pageTitle = 'Kalender Transaksi';
        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . '/views/calendar/index.php';
        require BASE_PATH . '/includes/footer.php';
    }
}
