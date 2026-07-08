<?php
require_once BASE_PATH . '/models/User.php';
require_once BASE_PATH . '/models/Category.php';
require_once BASE_PATH . '/models/Income.php';
require_once BASE_PATH . '/models/Expense.php';

class SettingsController
{
    private User $userModel;
    private PDO $db;

    public function __construct()
    {
        $this->userModel = new User();
        $this->db = Database::getConnection();
    }

    public function index(): void
    {
        $user = $this->userModel->findById(current_user_id());
        $pageTitle = 'Pengaturan';
        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . '/views/settings/index.php';
        require BASE_PATH . '/includes/footer.php';
    }

    public function updateProfile(): void
    {
        csrf_verify();
        $name = clean_input($_POST['name'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');

        if (mb_strlen($name) < 3) {
            set_flash('error', 'Nama minimal 3 karakter.');
            redirect('/index.php?page=settings');
        }

        $stmt = $this->db->prepare('UPDATE users SET name = :name WHERE id = :id');
        $stmt->execute(['name' => $name, 'id' => current_user_id()]);
        $_SESSION['user_name'] = $name;

        if ($newPassword !== '') {
            if (mb_strlen($newPassword) < 8 || !preg_match('/[A-Z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
                set_flash('error', 'Kata sandi baru minimal 8 karakter, mengandung huruf besar dan angka.');
                redirect('/index.php?page=settings');
            }
            $hash = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
            $stmt->execute(['password' => $hash, 'id' => current_user_id()]);
        }

        log_activity(current_user_id(), 'update_profile', 'Memperbarui profil');
        set_flash('success', 'Profil berhasil diperbarui.');
        redirect('/index.php?page=settings');
    }

    /** Backup seluruh database menjadi file .sql (native PHP, tanpa bergantung pada binary mysqldump). */
    public function backup(): void
    {
        require_admin();

        $filename = 'backup_cashflow_' . date('Ymd_His') . '.sql';
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        echo "-- Cash Flow App Database Backup\n-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        echo "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tables = $this->db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $createSql = $this->db->query("SHOW CREATE TABLE `$table`")->fetch();
            echo "DROP TABLE IF EXISTS `$table`;\n";
            echo $createSql['Create Table'] . ";\n\n";

            $rows = $this->db->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $columns = array_map(fn($c) => "`$c`", array_keys($row));
                $values = array_map(function ($v) {
                    if ($v === null) return 'NULL';
                    return $this->db->quote((string) $v);
                }, array_values($row));
                echo "INSERT INTO `$table` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
            }
            echo "\n";
        }

        echo "SET FOREIGN_KEY_CHECKS=1;\n";
        log_activity(current_user_id(), 'backup_database', 'Backup database diunduh');
        exit;
    }

    /** Restore database dari file .sql yang diunggah. */
    public function restore(): void
    {
        require_admin();
        csrf_verify();

        if (empty($_FILES['sql_file']['name']) || $_FILES['sql_file']['error'] !== UPLOAD_ERR_OK) {
            set_flash('error', 'Silakan pilih file .sql yang valid.');
            redirect('/index.php?page=settings');
        }

        $content = file_get_contents($_FILES['sql_file']['tmp_name']);
        if ($content === false) {
            set_flash('error', 'Gagal membaca file.');
            redirect('/index.php?page=settings');
        }

        // Pisahkan per statement (asumsi format dump standar tanpa ';' di dalam data multi-baris kompleks)
        $statements = array_filter(array_map('trim', explode(";\n", $content)));

        try {
            $this->db->beginTransaction();
            foreach ($statements as $statement) {
                if ($statement === '' || str_starts_with($statement, '--')) {
                    continue;
                }
                $this->db->exec($statement);
            }
            $this->db->commit();
            log_activity(current_user_id(), 'restore_database', 'Restore database dari file upload');
            set_flash('success', 'Database berhasil dipulihkan.');
        } catch (Throwable $e) {
            $this->db->rollBack();
            error_log('Restore failed: ' . $e->getMessage());
            set_flash('error', 'Restore gagal: ' . $e->getMessage());
        }

        redirect('/index.php?page=settings');
    }

    /**
     * Import transaksi dari file CSV.
     * Format kolom: type(income/expense),date(YYYY-MM-DD),category,party,amount,description,payment_method,status
     */
    public function importCsv(): void
    {
        csrf_verify();

        if (empty($_FILES['csv_file']['name']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            set_flash('error', 'Silakan pilih file CSV yang valid.');
            redirect('/index.php?page=settings');
        }

        $categoryModel = new Category();
        $income = new Income();
        $expense = new Expense();
        $userId = current_user_id();

        $categoryCache = [];
        $findCategory = function (string $name, string $type) use (&$categoryCache, $categoryModel, $userId) {
            $key = strtolower($name) . '|' . $type;
            if (isset($categoryCache[$key])) {
                return $categoryCache[$key];
            }
            foreach ($categoryModel->allForUser($userId, $type) as $cat) {
                if (strcasecmp($cat['name'], $name) === 0) {
                    return $categoryCache[$key] = (int) $cat['id'];
                }
            }
            return $categoryCache[$key] = $categoryModel->create($userId, $name, $type, 'bi-tag', '#6c757d');
        };

        $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $header = fgetcsv($handle);
        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 8) {
                $skipped++;
                continue;
            }
            [$type, $date, $categoryName, $party, $amount, $description, $paymentMethod, $status] = $row;
            $type = strtolower(trim($type)) === 'income' ? 'income' : 'expense';

            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($date)) || (float) $amount <= 0 || trim($party) === '') {
                $skipped++;
                continue;
            }

            $categoryId = $findCategory(trim($categoryName) ?: 'Lainnya', $type);
            $data = [
                'user_id' => $userId,
                'category_id' => $categoryId,
                'transaction_date' => trim($date),
                'amount' => (float) $amount,
                'party' => trim($party),
                'description' => trim($description),
                'payment_method' => in_array(trim($paymentMethod), ['cash', 'bank_transfer', 'e_wallet', 'credit_card', 'other'], true) ? trim($paymentMethod) : 'cash',
                'status' => in_array(trim($status), ['pending', 'completed', 'cancelled'], true) ? trim($status) : 'completed',
            ];

            $type === 'income' ? $income->create($data) : $expense->create($data);
            $imported++;
        }
        fclose($handle);

        log_activity($userId, 'import_csv', "Import $imported baris transaksi, $skipped dilewati");
        set_flash('success', "Import selesai: $imported transaksi berhasil, $skipped baris dilewati.");
        redirect('/index.php?page=settings');
    }
}
