<?php
namespace App\Models;

use CodeIgniter\Model;

class VerificationLogModel extends Model
{
    protected $table = 'verification_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['certificate_id', 'certificate_code', 'uploaded_hash', 'result', 'ip_address', 'user_agent'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
}
