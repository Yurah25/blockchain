<?php
namespace App\Controllers;

use App\Libraries\BlockchainService;
use App\Models\CertificateModel;
use App\Models\VerificationLogModel;
use Throwable;

class Verification extends BaseController
{
    public function index()
    {
        return view('verification/index', ['title' => 'Verifikasi Sertifikat', 'result' => null, 'oldCode' => '']);
    }

    public function check()
    {
        $code = strtoupper(trim((string) $this->request->getPost('certificate_code')));
        $file = $this->request->getFile('certificate_pdf');
        if ($code === '' || ! preg_match('/^CERT-[0-9]{4}-[A-F0-9]{16}$/', $code)) {
            return view('verification/index', ['title' => 'Verifikasi Sertifikat', 'result' => ['status' => 'invalid_input', 'message' => 'Kode sertifikat tidak sesuai format.'], 'oldCode' => $code]);
        }
        if (! $file || ! $file->isValid() || $file->hasMoved() || strtolower($file->getClientExtension()) !== 'pdf' || $file->getSize() > 5 * 1024 * 1024 || mime_content_type($file->getTempName()) !== 'application/pdf') {
            return view('verification/index', ['title' => 'Verifikasi Sertifikat', 'result' => ['status' => 'invalid_input', 'message' => 'Pilih file PDF yang valid (maksimal 5 MB).'], 'oldCode' => $code]);
        }

        $uploadedHash = hash_file('sha256', $file->getTempName());
        $certificate = (new CertificateModel())->where('certificate_code', $code)->first();
        try {
            $chain = new BlockchainService();
            $onChain = $chain->getByCodeHash(hash('sha256', $code));
            if (! $onChain['exists']) {
                $result = ['status' => 'not_found', 'message' => 'Kode sertifikat tidak tercatat di blockchain.'];
            } elseif (! hash_equals($onChain['document_hash'], $uploadedHash)) {
                $result = ['status' => 'modified', 'message' => 'HASH MISMATCH: file yang diunggah berbeda dari file yang diregistrasikan di blockchain.', 'expected_hash' => $onChain['document_hash'], 'uploaded_hash' => $uploadedHash];
            } elseif ($onChain['revoked']) {
                $result = ['status' => 'revoked', 'message' => 'Dokumen cocok dengan catatan blockchain, tetapi sertifikat telah dicabut.', 'expected_hash' => $onChain['document_hash'], 'uploaded_hash' => $uploadedHash];
            } else {
                $result = ['status' => 'valid', 'message' => 'VALID: kode dan hash file cocok dengan catatan blockchain.', 'expected_hash' => $onChain['document_hash'], 'uploaded_hash' => $uploadedHash];
            }
            $result['issuer'] = $onChain['issuer'];
            $result['issued_at'] = $onChain['issued_at'] ? date('Y-m-d H:i:s', $onChain['issued_at']) : '-';
            $result['certificate'] = $certificate;
            $result['chain'] = 'connected';
        } catch (Throwable $e) {
            $result = ['status' => 'chain_error', 'message' => 'Validasi tidak dapat disimpulkan karena blockchain tidak tersedia: ' . $e->getMessage(), 'uploaded_hash' => $uploadedHash, 'certificate' => $certificate];
        }

        $logStatus = $result['status'];
        (new VerificationLogModel())->insert([
            'certificate_id' => $certificate['id'] ?? null,
            'certificate_code' => $code,
            'uploaded_hash' => $uploadedHash,
            'result' => in_array($logStatus, ['valid', 'modified', 'revoked', 'not_found', 'chain_error', 'invalid_input'], true) ? $logStatus : 'chain_error',
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => substr((string) $this->request->getUserAgent(), 0, 255),
        ]);

        return view('verification/index', ['title' => 'Verifikasi Sertifikat', 'result' => $result, 'oldCode' => $code]);
    }
}
