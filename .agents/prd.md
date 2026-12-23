# Product Requirement Document (PRD)
## Sistem Informasi Manajemen Stok dan E-Katalog Toko Karya Notebook Komputer

**Versi:** 1.0  
**Tanggal:** 23 Mei 2026  
**Metodologi:** Waterfall (RAD-like iterations)  

---

## 1. Latar Belakang
Toko Karya Notebook Komputer bergerak di bidang penjualan laptop. Saat ini, pendataan produk dan pengecekan stok masih dilakukan secara konvensional melalui komunikasi WhatsApp yang terpusat pada pemilik. Hal ini menyebabkan:
- **Bottleneck informasi** – semua pihak harus bertanya ke pemilik.
- **Risiko kehilangan pelanggan** – respon lambat membuat calon pembeli beralih.
- **Fragmentasi data** – informasi stok berceceran di chat, tidak terstruktur.
- **Ketidakjelasan status** – tidak ada pembeda jelas antara *tersedia*, *dipesan (booked)*, dan *terjual*.
- **Minimnya transparansi** – reseller & karyawan tidak bisa mengakses stok mandiri.
- **Tidak ada katalog online** yang terhubung dengan stok real-time.

## 2. Tujuan
Membangun sistem berbasis web yang menyediakan:
1. Manajemen stok terpusat real-time (stok masuk, stok keluar via pesanan).
2. E-katalog laptop lengkap (spesifikasi, harga, status) yang bisa diakses pelanggan tanpa login.
3. Dashboard berbeda untuk admin/pemilik, karyawan, dan reseller.
4. Pembaruan data stok dan status secara langsung (AJAX polling).

## 3. Ruang Lingkup & Batasan
### 3.1 Ruang Lingkup
- Pengelolaan data produk (CRUD) oleh admin.
- Pencatatan stok masuk oleh admin.
- Pencatatan pesanan (stok keluar) oleh karyawan/reseller.
- Perubahan status pesanan oleh admin (pending, booked, terjual, batal) dengan penyesuaian stok otomatis.
- Tampilan katalog publik dengan filter (status, merk, kategori, pencarian) dan detail produk.
- Dashboard real-time stok untuk staff.
- Otentikasi berbasis peran (admin, karyawan, reseller).

### 3.2 Batasan
- Tidak mencakup payment gateway atau transaksi keuangan.
- Tidak mengelola pengiriman / logistik.
- Hanya untuk tiga peran: admin, karyawan/reseller, pelanggan (tanpa login).
- Data VGA bersifat opsional pada produk.
- Status produk hanya tiga: *tersedia*, *booked*, *terjual* (status *booked* boleh diganti *keeped* sesuai kebutuhan).
- Tidak ada fitur pemesanan langsung oleh pelanggan (self-service). Semua pemesanan dilakukan melalui staff.

## 4. Persona / Aktor
| Aktor            | Deskripsi                                                                                     |
|------------------|-----------------------------------------------------------------------------------------------|
| Admin (Pemilik)  | Akses penuh: kelola produk, stok masuk, lihat/ubah semua pesanan, dashboard analitik.        |
| Karyawan/Reseller| Dapat melihat stok real-time, input pesanan baru, melihat daftar pesanan sendiri. Tidak bisa mengubah data produk. |
| Pelanggan        | Hanya melihat katalog publik, mencari produk, melihat detail. Tidak perlu login.             |

## 5. Kebutuhan Fungsional (Functional Requirements)
### 5.1 Autentikasi
- Login dengan username & password.
- Logout.
- Pembatasan rute berdasarkan role (middleware).

### 5.2 Manajemen Produk (Admin)
- **Create**: tambah produk (kode, merk, nama, harga beli/jual, stok awal, spesifikasi).
- **Read**: lihat daftar produk dengan pagination.
- **Update**: edit detail produk, stok akan mempengaruhi status otomatis.
- **Delete**: hapus produk.

### 5.3 Stok Masuk (Admin)
- Form input: pilih produk, jumlah, keterangan.
- Tambah stok produk dan ubah status jika sebelumnya *terjual* dan stok > 0.
- Simpan riwayat stok masuk (user, waktu).

### 5.4 Pemesanan / Stok Keluar (Karyawan/Reseller)
- Form input pesanan: pilih produk, nama pelanggan, kontak, jumlah, status (pending/booked/terjual).
- Validasi stok: jika status bukan *pending*, stok harus mencukupi.
- Jika valid, kurangi stok produk dan perbarui status produk (booked/terjual) sesuai aturan.
- Simpan data pesanan (pencatat: user login).

### 5.5 Manajemen Pesanan (Admin)
- Lihat semua pesanan beserta status.
- Ubah status pesanan (pending → booked/terjual, booked → terjual/batal, dsb).
- Setiap perubahan status diikuti penyesuaian stok produk (pengembalian stok jika batal, dll).

### 5.6 Dashboard Staff
- Menampilkan tabel stok semua produk real-time (via AJAX polling setiap 10 detik).
- Tombol refresh manual.

### 5.7 Katalog Publik (Semua Pengunjung)
- Halaman katalog menampilkan grid produk.
- Filter: pencarian teks (nama, merk, prosesor), filter status, kategori.
- Responsive AJAX (tanpa reload halaman).
- Halaman detail produk (spesifikasi, stok, status, harga).

### 5.8 Alur Pembelian Pelanggan (Hybrid)
Sistem tidak menyediakan keranjang belanja atau checkout online, namun mendukung alur pembelian offline melalui integrasi dengan katalog.

1. Pelanggan menjelajahi katalog dan melihat detail produk.
2. Pada halaman detail, tersedia tombol "Pesan via WhatsApp" yang mengarahkan ke nomor toko dengan pesan otomatis berisi kode dan nama produk.
3. Pelanggan menghubungi toko (via WA/telepon), lalu staff memverifikasi stok dan harga.
4. Staff membuka form input pesanan di sistem (menu staff), memasukkan data pelanggan (nama, kontak), produk, jumlah, dan status pesanan (booked/pending).
5. Jika status bukan pending, stok otomatis berkurang, menghindari overselling.
6. Pelanggan melakukan pembayaran manual (transfer/tunai).
7. Admin mengubah status pesanan menjadi "terjual" setelah pembayaran dikonfirmasi, atau "batal" jika pelanggan membatalkan.

**Manfaat:**
- Pelanggan tetap mendapat informasi stok real-time sebelum menghubungi toko.
- Staff dapat mencatat pesanan tanpa menunggu konfirmasi pemilik.
- Stok selalu akurat karena terpusat.

### 5.9 Notifikasi Sederhana
- Pesan sukses/gagal setelah aksi (menggunakan session flash).

## 6. Kebutuhan Non-Fungsional
- **Real-time**: Stok di dashboard staff diperbarui otomatis ≤ 10 detik.
- **Responsif**: Tampilan optimal di desktop, tablet, dan ponsel (Bootstrap 5 breakpoints).
- **Keamanan**: Middleware autentikasi & otorisasi, proteksi CSRF.
- **Usability**: Antarmuka intuitif, warna kontras, ikon jelas.
- **Maintainability**: Kode mengikuti struktur Laravel MVC, Blade component.

## 7. Asumsi & Dependensi
- Tersedia server web (Apache/Nginx) dengan PHP ≥8.1 dan MySQL.
- Pengguna mengakses melalui browser modern.
- Koneksi internet stabil untuk AJAX polling.
- Data awal diisi melalui Laravel Seeder.

## 8. Glosarium
- **Booked**: Status barang sudah dipesan tetapi belum dibayar lunas.
- **Keeped** (opsional): Alternatif istilah booked.
- **Stok Masuk**: Penambahan unit produk ke inventaris.
- **Stok Keluar**: Pengurangan stok karena pesanan.

## 9. Persetujuan
Dokumen ini telah ditinjau dan disetujui oleh Product Owner (Pemilik Toko Karya Notebook Komputer) pada tanggal 23 Mei 2026.
