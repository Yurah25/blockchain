<?php
namespace App\Controllers;

use App\Libraries\BlockchainService;
use Throwable;

class System extends BaseController
{
    public function health()
    {
        try {
            return $this->response->setJSON(['ok' => true, 'blockchain' => (new BlockchainService())->health()]);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(503)->setJSON(['ok' => false, 'error' => $e->getMessage()]);
        }
    }
}
