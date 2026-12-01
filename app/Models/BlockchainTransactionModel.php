<?php
namespace App\Models;

use CodeIgniter\Model;

class BlockchainTransactionModel extends Model
{
    protected $table = 'blockchain_transactions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['certificate_id', 'tx_hash', 'tx_type', 'block_number', 'from_address', 'status', 'error_message'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
}
