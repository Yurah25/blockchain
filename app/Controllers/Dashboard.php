<?php
namespace App\Controllers;

use App\Libraries\BlockchainService;
use App\Models\CertificateModel;
use App\Models\VerificationLogModel;
use Throwable;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $data = [
            'title' => 'Dashboard',
            'total' => (new CertificateModel())->countAllResults(),
            'active' => (new CertificateModel())->where('status', 'active')->countAllResults(),
            'revoked' => (new CertificateModel())->where('status', 'revoked')->countAllResults(),
            'checks' => (new VerificationLogModel())->countAllResults(),
            'recent' => (new CertificateModel())->orderBy('id', 'DESC')->findAll(5),
            'chain' => null,
            'chainError' => null,
        ];
        try { $data['chain'] = (new BlockchainService())->health(); }
        catch (Throwable $e) { $data['chainError'] = $e->getMessage(); }
        return view('dashboard/index', $data);
    }
}
