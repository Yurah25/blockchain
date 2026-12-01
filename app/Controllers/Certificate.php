<?php
namespace App\Controllers;

use App\Libraries\BlockchainService;
use App\Models\BlockchainTransactionModel;
use App\Models\CertificateModel;
use RuntimeException;
use Throwable;

class Certificate extends BaseController
{
    public function index()
    {
        $model = new CertificateModel();
        $term = trim((string) $this->request->getGet('q'));
        if ($term !== '') {
            $model->groupStart()->like('certificate_code', $term)->orLike('recipient_name', $term)->orLike('certificate_title', $term)->groupEnd();
        }
        return view('certificates/index', ['title' => 'Data Sertifikat', 'certificates' => $model->orderBy('id', 'DESC')->paginate(10), 'pager' => $model->pager, 'q' => $term]);
    }

    public function new()
    {
        return view('certificates/new', ['title' => 'Terbitkan Sertifikat']);
    }

    public function create()
    {
        $rules = [
            'recipient_name' => 'required|min_length[3]|max_length[150]',
            'certificate_title' => 'required|min_length[3]|max_length[200]',
            'issuer_name' => 'required|min_length[3]|max_length[150]',
            'issue_date' => 'required|valid_date[Y-m-d]',
            'certificate_pdf' => 'uploaded[certificate_pdf]|max_size[certificate_pdf,5120]|ext_in[certificate_pdf,pdf]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('certificate_pdf');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'File PDF tidak valid.');
        }
        $mime = mime_content_type($file->getTempName());
        if ($mime !== 'application/pdf') {
            return redirect()->back()->withInput()->with('error', 'File harus berupa PDF (MIME application/pdf).');
        }

        $code = 'CERT-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(8)));
        $codeHash = hash('sha256', strtoupper(trim($code)));
        $fileHash = hash_file('sha256', $file->getTempName());
        $filename = $file->getRandomName();
        $targetDir = WRITEPATH . 'uploads/certificates';
        if (! is_dir($targetDir) && ! mkdir($targetDir, 0750, true) && ! is_dir($targetDir)) {
            return redirect()->back()->withInput()->with('error', 'Folder penyimpanan tidak dapat dibuat.');
        }
        if (! $file->move($targetDir, $filename)) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan file sertifikat.');
        }

        $model = new CertificateModel();
        $certificateId = $model->insert([
            'certificate_code' => $code,
            'code_hash' => $codeHash,
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'certificate_title' => trim((string) $this->request->getPost('certificate_title')),
            'issuer_name' => trim((string) $this->request->getPost('issuer_name')),
            'issue_date' => $this->request->getPost('issue_date'),
            'description' => trim((string) $this->request->getPost('description')),
            'stored_filename' => $filename,
            'file_hash' => $fileHash,
            'status' => 'pending',
            'issued_by' => (int) session()->get('user_id'),
        ], true);

        try {
            $chain = new BlockchainService();
            $existing = $chain->getByCodeHash($codeHash);
            if ($existing['exists']) throw new RuntimeException('Kode sertifikat sudah ada di blockchain. Buat kode baru.');
            $receipt = $chain->register($codeHash, $fileHash);
            $model->update($certificateId, [
                'status' => 'active',
                'blockchain_tx_hash' => $receipt['tx_hash'],
                'blockchain_block_number' => $receipt['block_number'],
                'issuer_address' => $receipt['from'],
            ]);
            (new BlockchainTransactionModel())->insert([
                'certificate_id' => $certificateId, 'tx_hash' => $receipt['tx_hash'], 'tx_type' => 'register',
                'block_number' => $receipt['block_number'], 'from_address' => $receipt['from'], 'status' => 'confirmed',
            ]);
            return redirect()->to(site_url('certificates/' . $certificateId))->with('success', 'Sertifikat berhasil diterbitkan dan dicatat ke blockchain.');
        } catch (Throwable $e) {
            (new BlockchainTransactionModel())->insert([
                'certificate_id' => $certificateId, 'tx_hash' => null, 'tx_type' => 'register', 'status' => 'failed', 'error_message' => substr($e->getMessage(), 0, 500),
            ]);
            return redirect()->to(site_url('certificates/' . $certificateId))->with('error', 'Data tersimpan dengan status pending, tetapi pencatatan blockchain gagal: ' . $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $certificate = (new CertificateModel())->find($id);
        if (! $certificate) return redirect()->to(site_url('certificates'))->with('error', 'Sertifikat tidak ditemukan.');
        $transactions = (new BlockchainTransactionModel())->where('certificate_id', $id)->orderBy('id', 'DESC')->findAll();
        return view('certificates/show', ['title' => 'Detail Sertifikat', 'certificate' => $certificate, 'transactions' => $transactions]);
    }

    public function revoke(int $id)
    {
        $model = new CertificateModel();
        $certificate = $model->find($id);
        if (! $certificate) return redirect()->to(site_url('certificates'))->with('error', 'Sertifikat tidak ditemukan.');
        if ($certificate['status'] !== 'active') return redirect()->back()->with('error', 'Hanya sertifikat aktif yang dapat dicabut.');
        try {
            $receipt = (new BlockchainService())->revoke($certificate['code_hash']);
            $model->update($id, ['status' => 'revoked', 'revoked_at' => date('Y-m-d H:i:s')]);
            (new BlockchainTransactionModel())->insert([
                'certificate_id' => $id, 'tx_hash' => $receipt['tx_hash'], 'tx_type' => 'revoke',
                'block_number' => $receipt['block_number'], 'from_address' => $receipt['from'], 'status' => 'confirmed',
            ]);
            return redirect()->to(site_url('certificates/' . $id))->with('success', 'Pencabutan berhasil dicatat ke blockchain.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Pencabutan blockchain gagal: ' . $e->getMessage());
        }
    }
}
