# Naskah video CertiChain

## Video 1 - Presentasi sistem (durasi target 5-7 menit)
1. Pembukaan: sebut nama sistem dan masalah pemalsuan/perubahan sertifikat digital.
2. Tujuan: menyediakan verifikasi integritas dokumen yang dapat diperiksa.
3. Arsitektur: PHP CodeIgniter 4 menangani aplikasi; MySQL menyimpan metadata; Solidity mencatat hash kode dan hash PDF; Hardhat 3 menyediakan node blockchain lokal; Node.js hanya menjalankan node pengembangan, bukan backend aplikasi.
4. Jelaskan SHA-256: dokumen yang sama menghasilkan hash yang sama; perubahan byte pada dokumen menghasilkan hash yang berbeda.
5. Jelaskan peran smart contract: register, getByCodeHash, dan revoke.
6. Batasan: blockchain lokal adalah lingkungan demo; bukan sertifikasi institusional dan bukan deployment produksi.

## Video 2 - Demonstrasi sistem (durasi target 6-9 menit)
1. Tampilkan Hardhat node berjalan dan RPC/chain ID.
2. Tampilkan Remix, source contract, transaksi deployment, dan alamat kontrak.
3. Tampilkan `.env` (sembunyikan informasi sensitif jika ada) dan halaman `/health`.
4. Login sebagai admin.
5. Terbitkan satu file PDF demo. Tunjukkan kode sertifikat, SHA-256, transaction hash, dan block number.
6. Verifikasi file PDF asli dengan kode yang sesuai. Tunjukkan hasil VALID dan kecocokan hash.
7. Buat salinan PDF, ubah satu konten atau metadata, lalu simpan sebagai file PDF baru. Verifikasi ulang dengan kode yang sama. Tunjukkan hasil MODIFIED dan dua hash yang berbeda.
8. Cabut sertifikat melalui aplikasi. Verifikasi PDF asli kembali dan tunjukkan hasil REVOKED.
9. Tutup dengan penjelasan bahwa PHP mengambil hash acuan dari blockchain melalui eth_call.

## Checklist sebelum merekam
- Hardhat node tidak di-reset di tengah demo.
- Kontrak yang benar sudah dicatat di `.env`.
- Akun pengirim sama dengan owner kontrak.
- File asli dan salinan yang dimodifikasi sudah disiapkan.
- Jangan merekam seed phrase atau private key.
- Pastikan transaction hash dan block number tampil.
