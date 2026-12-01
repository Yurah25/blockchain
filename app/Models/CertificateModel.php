<?php
namespace App\Models;

use CodeIgniter\Model;

class CertificateModel extends Model
{
    protected $table = 'certificates';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'certificate_code', 'code_hash', 'recipient_name', 'certificate_title', 'issuer_name',
        'issue_date', 'description', 'stored_filename', 'file_hash', 'status', 'blockchain_tx_hash',
        'blockchain_block_number', 'issuer_address', 'issued_by', 'revoked_at',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
