<?php
require_once BASE_PATH . '/models/Category.php';

class CategoryController
{
    private Category $model;

    public function __construct()
    {
        $this->model = new Category();
    }

    public function index(): void
    {
        $userId = current_user_id();
        $incomeCategories = $this->model->allForUser($userId, 'income');
        $expenseCategories = $this->model->allForUser($userId, 'expense');

        $pageTitle = 'Kategori Transaksi';
        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . '/views/category/index.php';
        require BASE_PATH . '/includes/footer.php';
    }

    public function store(): void
    {
        csrf_verify();
        $name = clean_input($_POST['name'] ?? '');
        $type = in_array($_POST['type'] ?? '', ['income', 'expense'], true) ? $_POST['type'] : 'expense';
        $icon = clean_input($_POST['icon'] ?? '') ?: 'bi-tag';
        $color = clean_input($_POST['color'] ?? '') ?: '#6c757d';

        if (mb_strlen($name) < 2) {
            set_flash('error', 'Nama kategori minimal 2 karakter.');
            redirect('/index.php?page=category');
        }

        try {
            $this->model->create(current_user_id(), $name, $type, $icon, $color);
            set_flash('success', 'Kategori berhasil ditambahkan.');
        } catch (PDOException $e) {
            set_flash('error', 'Kategori dengan nama tersebut sudah ada.');
        }

        redirect('/index.php?page=category');
    }

    public function update(): void
    {
        csrf_verify();
        $id = (int) ($_POST['id'] ?? 0);
        $name = clean_input($_POST['name'] ?? '');
        $icon = clean_input($_POST['icon'] ?? '') ?: 'bi-tag';
        $color = clean_input($_POST['color'] ?? '') ?: '#6c757d';

        $ok = $this->model->update($id, current_user_id(), $name, $icon, $color);
        set_flash($ok ? 'success' : 'error', $ok ? 'Kategori berhasil diperbarui.' : 'Kategori tidak ditemukan atau bukan milik Anda.');
        redirect('/index.php?page=category');
    }

    public function delete(): void
    {
        csrf_verify();
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $ok = $this->model->delete($id, current_user_id());
            set_flash($ok ? 'success' : 'error', $ok ? 'Kategori berhasil dihapus.' : 'Kategori tidak ditemukan atau bukan milik Anda.');
        } catch (PDOException $e) {
            set_flash('error', 'Kategori tidak dapat dihapus karena masih digunakan pada transaksi.');
        }

        redirect('/index.php?page=category');
    }
}
