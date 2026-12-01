# Blockchain Lokal CertiChain (Hardhat 3.23.0)

Backend CertiChain tetap PHP CodeIgniter. PHP berkomunikasi dengan node EVM menggunakan HTTP JSON-RPC. Node.js hanya menjalankan Hardhat lokal, bukan backend web.

## Persyaratan
- Node.js 22.13.0 atau lebih baru.
- npm.

## Jalankan dari Terminal CMD kedua di VS Code (bukan Terminal Laragon)

```cmd
cd /d C:\laragon\www\CertiChain\blockchain
npm install
npm run node
```

Biarkan terminal node terbuka. RPC `http://127.0.0.1:8545`, Chain ID `31337`. Hardhat menampilkan akun dan private key dummy lokal. Gunakan akun pertama hanya untuk demo lokal. Jangan gunakan kunci tersebut pada jaringan publik.

## Deploy dengan Remix + MetaMask
1. Buka Remix IDE di browser.
2. Buat `CertificateRegistry.sol`, salin isi file dari folder blockchain.
3. Pilih Solidity 0.8.28 dan compile.
4. Tambahkan network MetaMask: nama `CertiChain Local`, RPC `http://127.0.0.1:8545`, Chain ID `31337`, simbol `ETH`.
5. Import akun Hardhat pertama dari output node ke MetaMask. Akun yang sama harus menjadi owner saat deploy.
6. Remix → Deploy & Run → Injected Provider - MetaMask. Pastikan jaringan lokal dan akun pertama. Deploy `CertificateRegistry`.
7. Salin alamat kontrak yang baru dibuat.

## Konfigurasi PHP

Isi `.env` pada root project:

```ini
BLOCKCHAIN_RPC_URL = 'http://127.0.0.1:8545'
BLOCKCHAIN_CONTRACT_ADDRESS = '0xALAMAT_KONTRAK'
BLOCKCHAIN_FROM_ADDRESS = ''
```

Kosongkan `BLOCKCHAIN_FROM_ADDRESS` supaya PHP memakai akun pertama `eth_accounts`. Akun pertama itu harus owner kontrak.

## Skenario uji
1. Pastikan MySQL, server PHP, dan Hardhat node menyala.
2. Buka `http://127.0.0.1:8081/health`; harapkan `ok: true`.
3. Login admin, terbitkan PDF.
4. Verifikasi PDF yang sama: `VALID`.
5. Ubah salinan PDF dan verifikasi dengan kode sama: `MODIFIED` / hash mismatch.
6. Cabut sertifikat, verifikasi PDF asli: `REVOKED`.
7. Kode tidak dikenal: `NOT FOUND`.
8. Matikan node: sistem harus menampilkan `CHAIN ERROR`, bukan `VALID`.

## Reset lokal

Hardhat node menyimpan state hanya selama proses berjalan. Setelah node dihentikan/restart, deploy ulang kontrak, perbarui `.env`, dan buat data demo baru. Jangan ekspos RPC ke jaringan publik.
