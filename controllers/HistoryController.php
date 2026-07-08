<?php
require_once BASE_PATH . '/models/Income.php';
require_once BASE_PATH . '/models/Expense.php';
require_once BASE_PATH . '/models/Category.php';

/**
 * Riwayat Transaksi: gabungan Uang Masuk & Uang Keluar dengan
 * search, filter, sort, pagination, export Excel/PDF/CSV, dan print.
 */
class HistoryController
{
    private Income $income;
    private Expense $expense;
    private Category $categoryModel;

    public function __construct()
    {
        $this->income = new Income();
        $this->expense = new Expense();
        $this->categoryModel = new Category();
    }

    private function getFilters(): array
    {
        return array_filter([
            'keyword' => clean_input($_GET['keyword'] ?? ''),
            'category_id' => $_GET['category_id'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
            'min_amount' => $_GET['min_amount'] ?? '',
            'max_amount' => $_GET['max_amount'] ?? '',
            'status' => $_GET['status'] ?? '',
        ]);
    }

    /** Ambil & gabungkan seluruh transaksi (income + expense) sesuai filter, terurut. */
    private function getCombined(): array
    {
        $userId = scope_user_id();
        $filters = $this->getFilters();
        $type = $_GET['type'] ?? '';

        $rows = [];
        if ($type !== 'expense') {
            foreach ($this->income->all($userId, $filters) as $r) {
                $r['flow'] = 'income';
                $r['party'] = $r['source'];
                $rows[] = $r;
            }
        }
        if ($type !== 'income') {
            foreach ($this->expense->all($userId, $filters) as $r) {
                $r['flow'] = 'expense';
                $r['party'] = $r['destination'];
                $rows[] = $r;
            }
        }

        $sortBy = in_array($_GET['sort_by'] ?? '', ['transaction_date', 'amount'], true) ? $_GET['sort_by'] : 'transaction_date';
        $sortDir = strtoupper($_GET['sort_dir'] ?? 'DESC') === 'ASC' ? 1 : -1;
        usort($rows, fn($a, $b) => $sortDir * ($a[$sortBy] <=> $b[$sortBy]));

        return $rows;
    }

    public function index(): void
    {
        $all = $this->getCombined();
        $page = max(1, (int) ($_GET['p'] ?? 1));
        $perPage = 15;
        $total = count($all);
        $data = array_slice($all, ($page - 1) * $perPage, $perPage);
        $totalPages = (int) ceil($total / $perPage);

        $categories = $this->categoryModel->allForUser(current_user_id());

        $pageTitle = 'Riwayat Transaksi';
        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . '/views/history/index.php';
        require BASE_PATH . '/includes/footer.php';
    }

    /** Export sederhana ke Excel (.xls) berbasis tabel HTML - dibuka native oleh Microsoft Excel. */
    public function exportExcel(): void
    {
        $rows = $this->getCombined();
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="riwayat_transaksi_' . date('Ymd_His') . '.xls"');
        echo "\xEF\xBB\xBF"; // BOM agar karakter UTF-8 terbaca benar di Excel
        require BASE_PATH . '/views/history/export_table.php';
    }

    public function exportPdf(): void
    {
        $rows = $this->getCombined();
        require BASE_PATH . '/views/history/print.php';
    }

    public function print(): void
    {
        $rows = $this->getCombined();
        require BASE_PATH . '/views/history/print.php';
    }
}
