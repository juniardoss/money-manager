<?php
require_once BASE_PATH . '/models/BaseTransactionModel.php';

/** Model Uang Masuk. */
class Income extends BaseTransactionModel
{
    protected string $table = 'income';
    protected string $partyField = 'source';
}
