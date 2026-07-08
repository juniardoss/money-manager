<?php
require_once BASE_PATH . '/models/Category.php';

/**
 * Base controller berisi logika CRUD yang identik antara Uang Masuk & Uang Keluar,
 * hanya berbeda pada nama tabel, kolom "pihak" (source/destination), dan folder view.
 */
abstract class BaseTransactionController
{
    protected $model;          // instance Income | Expense
    protected Category $categoryModel;
    protected string $uploadDir;
    protected string $partyField;  // 'source' | 'destination'
    protected string $partyLabel;  // Label form: 'Sumber Dana' | 'Tujuan Pengeluaran'
    protected string $flowType;    // 'income' | 'expense'
    protected string $viewDir;     // 'income' | 'expense'
    protected string $pageTitle;
    protected string $listPage;    // nilai query 'page' untuk kembali ke list

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    public function index(): void
    {
        $userId = scope_user_id();
        $filters = [
            'keyword' => clean_input($_GET['keyword'] ?? ''),
            'category_id' => $_GET['category_id'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
            'status' => $_GET['status'] ?? '',
            'sort_by' => $_GET['sort_by'] ?? 'transaction_date',
            'sort_dir' => $_GET['sort_dir'] ?? 'DESC',
        ];
        $page = max(1, (int) ($_GET['p'] ?? 1));
        $result = $this->model->paginate($userId, array_filter($filters), $page, 10);
        $categories = $this->categoryModel->allForUser(current_user_id(), $this->flowType);

        $pageTitle = $this->pageTitle;
        $viewDir = $this->viewDir;
        $partyField = $this->partyField;
        $partyLabel = $this->partyLabel;
        $listPage = $this->listPage;
        $flowType = $this->flowType;

        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . "/views/{$this->viewDir}/index.php";
        require BASE_PATH . '/includes/footer.php';
    }

    public function create(): void
    {
        $categories = $this->categoryModel->allForUser(current_user_id(), $this->flowType);
        $mode = 'create';
        $transaction = null;
        $pageTitle = 'Tambah ' . $this->pageTitle;
        $partyField = $this->partyField;
        $partyLabel = $this->partyLabel;
        $listPage = $this->listPage;

        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . "/views/{$this->viewDir}/form.php";
        require BASE_PATH . '/includes/footer.php';
    }

    public function store(): void
    {
        csrf_verify();
        $data = $this->validatedData();

        if (!empty($_FILES['proof_file']['name'])) {
            try {
                $data['proof_file'] = handle_upload($_FILES['proof_file'], $this->uploadDir);
            } catch (RuntimeException $e) {
                set_flash('error', $e->getMessage());
                redirect("/index.php?page={$this->listPage}&action=create");
            }
        }

        $data['user_id'] = current_user_id();
        $id = $this->model->create($data);
        log_activity(current_user_id(), "create_{$this->flowType}", "Menambahkan {$this->pageTitle} #$id");

        set_flash('success', ucfirst($this->pageTitle) . ' berhasil ditambahkan.');
        redirect("/index.php?page={$this->listPage}");
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $transaction = $this->model->find($id, scope_user_id());
        if (!$transaction) {
            set_flash('error', 'Data tidak ditemukan.');
            redirect("/index.php?page={$this->listPage}");
        }

        $categories = $this->categoryModel->allForUser(current_user_id(), $this->flowType);
        $mode = 'edit';
        $pageTitle = 'Edit ' . $this->pageTitle;
        $partyField = $this->partyField;
        $partyLabel = $this->partyLabel;
        $listPage = $this->listPage;

        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . "/views/{$this->viewDir}/form.php";
        require BASE_PATH . '/includes/footer.php';
    }

    public function update(): void
    {
        csrf_verify();
        $id = (int) ($_POST['id'] ?? 0);
        $userId = scope_user_id();

        $existing = $this->model->find($id, $userId);
        if (!$existing) {
            set_flash('error', 'Data tidak ditemukan.');
            redirect("/index.php?page={$this->listPage}");
        }

        $data = $this->validatedData();

        if (!empty($_FILES['proof_file']['name'])) {
            try {
                $data['proof_file'] = handle_upload($_FILES['proof_file'], $this->uploadDir);
                if (!empty($existing['proof_file'])) {
                    @unlink(rtrim($this->uploadDir, '/\\') . DIRECTORY_SEPARATOR . $existing['proof_file']);
                }
            } catch (RuntimeException $e) {
                set_flash('error', $e->getMessage());
                redirect("/index.php?page={$this->listPage}&action=edit&id=$id");
            }
        }

        $this->model->update($id, $userId, $data);
        log_activity(current_user_id(), "update_{$this->flowType}", "Memperbarui {$this->pageTitle} #$id");

        set_flash('success', ucfirst($this->pageTitle) . ' berhasil diperbarui.');
        redirect("/index.php?page={$this->listPage}");
    }

    public function delete(): void
    {
        csrf_verify();
        $id = (int) ($_POST['id'] ?? 0);
        $userId = scope_user_id();

        $existing = $this->model->find($id, $userId);
        $ok = $this->model->delete($id, $userId);

        if ($ok && !empty($existing['proof_file'])) {
            @unlink(rtrim($this->uploadDir, '/\\') . DIRECTORY_SEPARATOR . $existing['proof_file']);
        }

        log_activity(current_user_id(), "delete_{$this->flowType}", "Menghapus {$this->pageTitle} #$id");
        set_flash($ok ? 'success' : 'error', $ok ? ucfirst($this->pageTitle) . ' berhasil dihapus.' : 'Data tidak ditemukan.');
        redirect("/index.php?page={$this->listPage}");
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $transaction = $this->model->find($id, scope_user_id());
        if (!$transaction) {
            set_flash('error', 'Data tidak ditemukan.');
            redirect("/index.php?page={$this->listPage}");
        }

        $partyField = $this->partyField;
        $partyLabel = $this->partyLabel;
        $listPage = $this->listPage;
        $pageTitle = 'Detail ' . $this->pageTitle;

        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . "/views/{$this->viewDir}/show.php";
        require BASE_PATH . '/includes/footer.php';
    }

    /** Validasi & sanitasi input form transaksi. */
    private function validatedData(): array
    {
        $amount = parse_rupiah($_POST['amount'] ?? '0');
        $errors = [];

        $categoryId = (int) ($_POST['category_id'] ?? 0);
        if (!$this->categoryModel->isOwnedByUser($categoryId, current_user_id())) {
            $errors[] = 'Kategori tidak valid.';
        }
        $date = $_POST['transaction_date'] ?? '';
        if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $errors[] = 'Tanggal tidak valid.';
        }
        if ($amount <= 0) {
            $errors[] = 'Nominal harus lebih besar dari 0.';
        }
        $party = clean_input($_POST[$this->partyField] ?? '');
        if (mb_strlen($party) < 2) {
            $errors[] = "{$this->partyLabel} wajib diisi.";
        }
        $paymentMethod = $_POST['payment_method'] ?? 'cash';
        if (!in_array($paymentMethod, ['cash', 'bank_transfer', 'e_wallet', 'credit_card', 'other'], true)) {
            $paymentMethod = 'cash';
        }
        $status = $_POST['status'] ?? 'completed';
        if (!in_array($status, ['pending', 'completed', 'cancelled'], true)) {
            $status = 'completed';
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
            redirect("/index.php?page={$this->listPage}");
        }

        return [
            'category_id' => $categoryId,
            'transaction_date' => $date,
            'amount' => $amount,
            'party' => $party,
            'description' => clean_input($_POST['description'] ?? ''),
            'payment_method' => $paymentMethod,
            'status' => $status,
        ];
    }
}
