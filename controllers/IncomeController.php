<?php
require_once BASE_PATH . '/controllers/BaseTransactionController.php';
require_once BASE_PATH . '/models/Income.php';

class IncomeController extends BaseTransactionController
{
    public function __construct()
    {
        parent::__construct();
        $this->model = new Income();
        $this->uploadDir = UPLOAD_DIR_INCOME;
        $this->partyField = 'source';
        $this->partyLabel = 'Sumber Dana';
        $this->flowType = 'income';
        $this->viewDir = 'income';
        $this->pageTitle = 'Uang Masuk';
        $this->listPage = 'income';
    }
}
