# Panduan penggunaan CertiChain

Panduan ini digunakan setelah CertiChain berhasil dipasang di Laragon, database telah diimpor, smart contract telah dideploy, dan node Hardhat tetap berjalan.

## 1. Pastikan sistem siap

1. Jalankan Apache dan MySQL pada Laragon.
2. Pastikan terminal Hardhat masih aktif dan tidak menutup proses `npm run node`.
3. Buka `http://certichain.test/health`.
4. Respons `ok: true` menandakan PHP dapat membaca chain ID, akun RPC, dan alamat kontrak. Jika respons gagal, periksa RPC URL dan alamat kontrak di `.env`.

## 2. Login sebagai admin

1. Buka `http://certichain.test/login`.
2. Untuk instalasi demo awal gunakan `admin@certichain.local`.
3. Password awal: `Admin123!`.
4. Setelah login berhasil, buka menu **Ganti Password** dan ubah password awal.
5. Akun demo hanya untuk jaringan lokal dan jangan digunakan untuk layanan publik.

## 3. Menerbitkan sertifikat

1. Buka menu **Sertifikat** lalu pilih **Terbitkan Sertifikat**.
2. Isi nama penerima, judul sertifikat, nama penerbit, tanggal penerbitan, dan keterangan.
3. Pilih satu file PDF yang benar (maksimum 5 MB).
4. Klik **Hash & catat ke blockchain**.
5. Jika transaksi berhasil, halaman detail akan menampilkan kode sertifikat, SHA-256 PDF, transaction hash, nomor blok, alamat pengirim, dan status aktif.
6. Salin kode sertifikat untuk proses verifikasi.

Kode sertifikat memiliki format `CERT-YYYY-XXXXXXXXXXXXXXXX`, dengan 16 karakter acak heksadesimal setelah tahun.

## 4. Memverifikasi sertifikat asli

1. Buka menu **Verifikasi**.
2. Masukkan kode sertifikat dari langkah penerbitan.
3. Pilih file PDF asli yang sama persis dengan file saat penerbitan.
4. Klik **Verifikasi ke blockchain**.
5. Hasil yang diharapkan adalah `VALID` jika hash cocok dan sertifikat belum dicabut.
6. Perhatikan dua nilai hash: hash acuan dari blockchain dan hash file yang diunggah. Keduanya harus sama.

## 5. Menguji deteksi perubahan PDF

1. Buat salinan PDF uji. Jangan mengubah file asli.
2. Ubah konten atau metadata salinan PDF, lalu simpan sebagai file PDF baru.
3. Buka menu **Verifikasi**.
4. Masukkan kode sertifikat yang sama dengan penerbitan awal.
5. Unggah salinan PDF yang telah diubah.
6. Hasil yang diharapkan adalah `MODIFIED`, disertai hash yang berbeda.

`MODIFIED` berarti byte file yang diperiksa tidak identik dengan file yang hash-nya diregistrasikan. Hasil tersebut tidak menyimpulkan motif atau siapa yang mengubah dokumen.

## 6. Menguji pencabutan sertifikat

1. Login sebagai admin.
2. Buka detail sertifikat yang berstatus aktif.
3. Klik tombol **Cabut sertifikat** dan konfirmasi.
4. Aplikasi mengirim transaksi revoke ke smart contract.
5. Verifikasi kembali file PDF asli dengan kode yang sama.
6. Hasil yang diharapkan adalah `REVOKED`.

## 7. Menguji kode yang tidak terdaftar

1. Buka halaman verifikasi.
2. Masukkan kode valid secara format tetapi belum pernah diregistrasikan.
3. Unggah PDF uji.
4. Hasil yang diharapkan adalah `NOT FOUND`.

## 8. Menguji perubahan metadata database

Pengujian ini hanya dilakukan pada database demo:

1. Terbitkan sertifikat dan pastikan hash-nya telah tercatat pada blockchain.
2. Di phpMyAdmin, buka tabel `certificates` pada `certichain_db`.
3. Ubah nilai `file_hash` pada baris sertifikat demo (jangan mengubah `file_hash` pada blockchain karena memang tidak disimpan di MySQL).
4. Verifikasi PDF asli dengan kode yang sama.
5. Sistem seharusnya tetap memperoleh hash acuan dari smart contract melalui `eth_call`; jika PDF asli cocok dengan hash on-chain, hasil tetap `VALID`.
6. Pulihkan nilai database setelah pengujian.

## 9. Memahami status hasil

| Status | Makna |
|---|---|
| `VALID` | Kode terdaftar, hash PDF cocok, status belum dicabut |
| `MODIFIED` | Kode terdaftar tetapi hash PDF berbeda |
| `REVOKED` | Hash PDF cocok tetapi sertifikat sudah dicabut |
| `NOT FOUND` | Kode tidak memiliki record pada smart contract |
| `CHAIN ERROR` | Blockchain tidak dapat dihubungi atau pembacaan gagal |

Saat `CHAIN ERROR`, aplikasi tidak boleh menyatakan sertifikat valid. Periksa Hardhat node, RPC URL, chain ID, dan alamat kontrak.

## 10. Reset lingkungan demo

Hardhat node lokal bersifat sementara. Jika proses dihentikan dan chain dimulai ulang, alamat kontrak dan data sebelumnya dapat hilang. Jalankan ulang deployment kontrak, perbarui `BLOCKCHAIN_CONTRACT_ADDRESS` di `.env`, lalu bersihkan atau impor ulang data demo agar database sesuai dengan chain yang baru.
