<?php
require_once BASE_PATH . '/models/Income.php';
require_once BASE_PATH . '/models/Expense.php';

/** Laporan periodik: harian, mingguan, bulanan, tahunan, atau rentang tanggal bebas. */
class ReportController
{
    private Income $income;
    private Expense $expense;

    public function __construct()
    {
        $this->income = new Income();
        $this->expense = new Expense();
    }

    private function resolveDateRange(): array
    {
        $period = $_GET['period'] ?? 'monthly';
        $today = new DateTime();

        return match ($period) {
            'daily' => [$today->format('Y-m-d'), $today->format('Y-m-d')],
            'weekly' => [
                (clone $today)->modify('monday this week')->format('Y-m-d'),
                (clone $today)->modify('sunday this week')->format('Y-m-d'),
            ],
            'yearly' => [$today->format('Y') . '-01-01', $today->format('Y') . '-12-31'],
            'custom' => [
                $_GET['date_from'] ?? $today->format('Y-m-01'),
                $_GET['date_to'] ?? $today->format('Y-m-t'),
            ],
            default => [$today->format('Y-m-01'), $today->format('Y-m-t')], // monthly
        };
    }

    private function buildReport(): array
    {
        [$from, $to] = $this->resolveDateRange();
        $userId = scope_user_id();

        $incomeRows = array_map(fn($r) => $r + ['flow' => 'income', 'party' => $r['source']],
            $this->income->all($userId, ['date_from' => $from, 'date_to' => $to]));
        $expenseRows = array_map(fn($r) => $r + ['flow' => 'expense', 'party' => $r['destination']],
            $this->expense->all($userId, ['date_from' => $from, 'date_to' => $to]));

        $rows = array_merge($incomeRows, $expenseRows);
        usort($rows, fn($a, $b) => strtotime($b['transaction_date']) <=> strtotime($a['transaction_date']));

        return [
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'total_income' => $this->income->totalAmount($userId, $from, $to),
            'total_expense' => $this->expense->totalAmount($userId, $from, $to),
        ];
    }

    public function index(): void
    {
        $report = $this->buildReport();
        extract($report);
        $period = $_GET['period'] ?? 'monthly';

        $pageTitle = 'Laporan';
        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . '/views/report/index.php';
        require BASE_PATH . '/includes/footer.php';
    }

    public function exportCsv(): void
    {
        $report = $this->buildReport();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="laporan_' . date('Ymd_His') . '.csv"');
        $out = fopen('php://output', 'w');
        fputs($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Tanggal', 'Jenis', 'Kategori', 'Pihak', 'Keterangan', 'Nominal', 'Metode Pembayaran', 'Status']);
        foreach ($report['rows'] as $row) {
            fputcsv($out, [
                $row['transaction_date'],
                $row['flow'] === 'income' ? 'Uang Masuk' : 'Uang Keluar',
                $row['category_name'],
                $row['party'],
                $row['description'],
                $row['amount'],
                $row['payment_method'],
                $row['status'],
            ]);
        }
        fclose($out);
    }

    public function exportExcel(): void
    {
        $report = $this->buildReport();
        $rows = $report['rows'];
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="laporan_' . date('Ymd_His') . '.xls"');
        echo "\xEF\xBB\xBF";
        require BASE_PATH . '/views/history/export_table.php';
    }

    public function exportPdf(): void
    {
        $report = $this->buildReport();
        $rows = $report['rows'];
        require BASE_PATH . '/views/history/print.php';
    }
}
