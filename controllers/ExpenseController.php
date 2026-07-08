<?php
require_once BASE_PATH . '/controllers/BaseTransactionController.php';
require_once BASE_PATH . '/models/Expense.php';

class ExpenseController extends BaseTransactionController
{
    public function __construct()
    {
        parent::__construct();
        $this->model = new Expense();
        $this->uploadDir = UPLOAD_DIR_EXPENSE;
        $this->partyField = 'destination';
        $this->partyLabel = 'Tujuan Pengeluaran';
        $this->flowType = 'expense';
        $this->viewDir = 'expense';
        $this->pageTitle = 'Uang Keluar';
        $this->listPage = 'expense';
    }
}
