<?php
require_once BASE_PATH . '/models/BaseTransactionModel.php';

/** Model Uang Keluar. */
class Expense extends BaseTransactionModel
{
    protected string $table = 'expenses';
    protected string $partyField = 'destination';
}
