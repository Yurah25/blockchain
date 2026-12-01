<?php
namespace App\Libraries;

use RuntimeException;

/**
 * CertiChain ABI encoder/decoder for the small CertificateRegistry contract.
 * Ethereum function selectors below are Keccak-256 selectors generated from the ABI signatures.
 */
class BlockchainService
{
    private JsonRpcClient $rpc;
    private string $contract;

    private const REGISTER_SELECTOR = 'ccf4a58b'; // registerCertificate(bytes32,bytes32)
    private const REVOKE_SELECTOR = 'c6cbc52a';   // revokeCertificate(bytes32)
    private const GET_SELECTOR = '3c240768';      // getCertificateByCodeHash(bytes32)

    public function __construct(?JsonRpcClient $rpc = null)
    {
        $this->rpc = $rpc ?? new JsonRpcClient();
        $this->contract = strtolower(trim((string) env('BLOCKCHAIN_CONTRACT_ADDRESS', '')));
        if (! preg_match('/^0x[a-f0-9]{40}$/', $this->contract)) {
            throw new RuntimeException('BLOCKCHAIN_CONTRACT_ADDRESS belum diisi dengan alamat kontrak 0x + 40 karakter hex.');
        }
    }

    public function health(): array
    {
        $chainId = $this->rpc->call('eth_chainId');
        $accounts = $this->rpc->call('eth_accounts');
        return [
            'chain_id' => hexdec($chainId),
            'rpc_url' => (string) env('BLOCKCHAIN_RPC_URL', 'http://127.0.0.1:8545'),
            'accounts' => is_array($accounts) ? $accounts : [],
            'contract' => $this->contract,
        ];
    }

    public function getSender(): string
    {
        $configured = strtolower(trim((string) env('BLOCKCHAIN_FROM_ADDRESS', '')));
        if ($configured !== '') {
            if (! preg_match('/^0x[a-f0-9]{40}$/', $configured)) {
                throw new RuntimeException('BLOCKCHAIN_FROM_ADDRESS tidak valid.');
            }
            return $configured;
        }
        $accounts = $this->rpc->call('eth_accounts');
        if (! is_array($accounts) || empty($accounts[0])) {
            throw new RuntimeException('Node tidak mengembalikan akun yang dapat digunakan.');
        }
        return strtolower($accounts[0]);
    }

    public function register(string $codeHash, string $documentHash): array
    {
        $from = $this->getSender();
        $data = '0x' . self::REGISTER_SELECTOR . $this->word($codeHash) . $this->word($documentHash);
        return $this->sendTransaction($from, $data, 'register');
    }

    public function revoke(string $codeHash): array
    {
        $from = $this->getSender();
        $data = '0x' . self::REVOKE_SELECTOR . $this->word($codeHash);
        return $this->sendTransaction($from, $data, 'revoke');
    }

    public function getByCodeHash(string $codeHash): array
    {
        $data = '0x' . self::GET_SELECTOR . $this->word($codeHash);
        $result = $this->rpc->call('eth_call', [[
            'to' => $this->contract,
            'data' => $data,
        ], 'latest']);

        $hex = strtolower(preg_replace('/^0x/', '', (string) $result));
        if ($hex === '' || strlen($hex) < 320) {
            throw new RuntimeException('Output eth_call tidak lengkap. Pastikan alamat kontrak dan ABI benar.');
        }
        $words = str_split(substr($hex, 0, 320), 64);
        return [
            'document_hash' => $words[0],
            'exists' => hexdec(substr($words[1], -1)) === 1,
            'revoked' => hexdec(substr($words[2], -1)) === 1,
            'issuer' => '0x' . substr($words[3], -40),
            'issued_at' => (int) hexdec($words[4]),
        ];
    }

    private function sendTransaction(string $from, string $data, string $type): array
    {
        $txHash = $this->rpc->call('eth_sendTransaction', [[
            'from' => $from,
            'to' => $this->contract,
            'data' => $data,
            'gas' => '0x7A120',
        ]]);
        if (! is_string($txHash) || ! preg_match('/^0x[a-fA-F0-9]{64}$/', $txHash)) {
            throw new RuntimeException('Node tidak mengembalikan transaction hash yang valid.');
        }

        $receipt = null;
        $maxAttempts = 40;
        for ($i = 0; $i < $maxAttempts; $i++) {
            $receipt = $this->rpc->call('eth_getTransactionReceipt', [$txHash]);
            if (is_array($receipt)) {
                break;
            }
            usleep(250000);
        }
        if (! is_array($receipt)) {
            throw new RuntimeException('Transaksi dikirim tetapi receipt belum tersedia. Periksa node blockchain. TX: ' . $txHash);
        }
        if (isset($receipt['status']) && strtolower($receipt['status']) !== '0x1') {
            throw new RuntimeException('Transaksi blockchain gagal (status receipt bukan 0x1). TX: ' . $txHash);
        }

        return [
            'type' => $type,
            'tx_hash' => $txHash,
            'block_number' => isset($receipt['blockNumber']) ? (int) hexdec($receipt['blockNumber']) : null,
            'from' => $from,
            'status' => 'confirmed',
            'gas_used' => isset($receipt['gasUsed']) ? (int) hexdec($receipt['gasUsed']) : null,
        ];
    }

    private function word(string $hex): string
    {
        $hex = strtolower(preg_replace('/^0x/', '', trim($hex)));
        if (! preg_match('/^[a-f0-9]{64}$/', $hex)) {
            throw new RuntimeException('Hash harus terdiri dari 64 karakter hexadecimal (SHA-256).');
        }
        return $hex;
    }
}
