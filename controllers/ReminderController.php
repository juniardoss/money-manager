<?php
require_once BASE_PATH . '/models/Reminder.php';

class ReminderController
{
    private Reminder $model;

    public function __construct()
    {
        $this->model = new Reminder();
    }

    public function index(): void
    {
        $reminders = $this->model->allForUser(current_user_id());
        $pageTitle = 'Pengingat Tagihan';
        require BASE_PATH . '/includes/header.php';
        require BASE_PATH . '/views/reminders/index.php';
        require BASE_PATH . '/includes/footer.php';
    }

    public function store(): void
    {
        csrf_verify();
        $title = clean_input($_POST['title'] ?? '');
        $amount = trim((string) ($_POST['amount'] ?? '')) !== '' ? parse_rupiah($_POST['amount']) : null;
        $dueDate = $_POST['due_date'] ?? '';
        $repeat = in_array($_POST['repeat_type'] ?? '', ['none', 'weekly', 'monthly', 'yearly'], true) ? $_POST['repeat_type'] : 'none';
        $notes = clean_input($_POST['notes'] ?? '');

        if (mb_strlen($title) < 2 || !$dueDate) {
            set_flash('error', 'Judul dan tanggal jatuh tempo wajib diisi.');
            redirect('/index.php?page=reminders');
        }

        $this->model->create(current_user_id(), $title, $amount, $dueDate, $repeat, $notes);
        set_flash('success', 'Pengingat tagihan berhasil ditambahkan.');
        redirect('/index.php?page=reminders');
    }

    public function update(): void
    {
        csrf_verify();
        $id = (int) ($_POST['id'] ?? 0);
        $title = clean_input($_POST['title'] ?? '');
        $amount = trim((string) ($_POST['amount'] ?? '')) !== '' ? parse_rupiah($_POST['amount']) : null;
        $dueDate = $_POST['due_date'] ?? '';
        $repeat = in_array($_POST['repeat_type'] ?? '', ['none', 'weekly', 'monthly', 'yearly'], true) ? $_POST['repeat_type'] : 'none';
        $notes = clean_input($_POST['notes'] ?? '');
        $isPaid = !empty($_POST['is_paid']);

        $ok = $this->model->update($id, current_user_id(), $title, $amount, $dueDate, $repeat, $notes, $isPaid);
        set_flash($ok ? 'success' : 'error', $ok ? 'Pengingat berhasil diperbarui.' : 'Data tidak ditemukan.');
        redirect('/index.php?page=reminders');
    }

    public function delete(): void
    {
        csrf_verify();
        $id = (int) ($_POST['id'] ?? 0);
        $ok = $this->model->delete($id, current_user_id());
        set_flash($ok ? 'success' : 'error', $ok ? 'Pengingat berhasil dihapus.' : 'Data tidak ditemukan.');
        redirect('/index.php?page=reminders');
    }
}
