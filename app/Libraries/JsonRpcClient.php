<?php
namespace App\Libraries;

use RuntimeException;

/** Minimal HTTP JSON-RPC client. No JavaScript backend or Web3 PHP package is used. */
class JsonRpcClient
{
    private string $url;
    private int $requestId = 1;

    public function __construct(?string $url = null)
    {
        $this->url = $url ?: (string) env('BLOCKCHAIN_RPC_URL', 'http://127.0.0.1:8545');
        $parts = parse_url($this->url);
        if (! is_array($parts) || ! in_array($parts['scheme'] ?? '', ['http', 'https'], true)) {
            throw new RuntimeException('BLOCKCHAIN_RPC_URL harus berupa URL HTTP/HTTPS yang valid.');
        }
        $host = $parts['host'] ?? '';
        if (! in_array($host, ['127.0.0.1', 'localhost', '::1'], true)) {
            throw new RuntimeException('Mode demo hanya diizinkan memakai RPC lokal (localhost/127.0.0.1).');
        }
    }

    public function call(string $method, array $params = [])
    {
        $payload = json_encode([
            'jsonrpc' => '2.0', 'method' => $method, 'params' => $params, 'id' => $this->requestId++, 
        ], JSON_THROW_ON_ERROR);

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
                'content' => $payload,
                'timeout' => 15,
                'ignore_errors' => true,
            ],
        ]);
        $body = @file_get_contents($this->url, false, $context);
        if ($body === false) {
            $error = error_get_last();
            throw new RuntimeException('Tidak dapat menghubungi blockchain RPC: ' . ($error['message'] ?? 'koneksi gagal'));
        }

        $decoded = json_decode($body, true);
        if (! is_array($decoded)) {
            throw new RuntimeException('Respons RPC bukan JSON yang valid.');
        }
        if (isset($decoded['error'])) {
            $message = $decoded['error']['message'] ?? 'RPC error';
            throw new RuntimeException('Blockchain RPC: ' . $message);
        }
        if (! array_key_exists('result', $decoded)) {
            throw new RuntimeException('Respons RPC tidak memiliki field result.');
        }
        return $decoded['result'];
    }
}
