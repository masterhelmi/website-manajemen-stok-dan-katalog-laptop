# Design & UI/UX Guidelines
## Sistem Informasi Manajemen Stok dan E-Katalog Toko Karya Notebook Komputer

---

## 1. Filosofi Desain
- **Kesederhanaan**: Tampilan bersih, minim distraksi, fokus pada informasi stok.
- **Kejelasan Status**: Penggunaan warna ikonik untuk status (hijau = tersedia, kuning = booked, merah = terjual).
- **Kecepatan**: Desain ringan, komponen AJAX, loading indikator jika perlu.

---

## 2. Palet Warna
| Warna          | Kode Hex   | Penggunaan                                          |
|----------------|------------|-----------------------------------------------------|
| Biru Tua       | `#1e3a5f`  | Header, footer, aksen utama.                       |
| Biru Muda      | `#1a73e8`  | Tombol utama, link, elemen aktif.                  |
| Hijau Sukses   | `#0d9488`  | Status *tersedia*, tombol simpan.                   |
| Kuning Warning | `#f59e0b`  | Status *booked*, peringatan.                        |
| Merah Danger   | `#ef4444`  | Status *terjual*, tombol hapus, error.              |
| Abu Tua        | `#64748b`  | Teks sekunder, ikon non-aktif.                     |
| Latar          | `#f8fafc`  | Background halaman.                                 |
| Putih          | `#ffffff`  | Kartu, konten area.                                 |

---

## 3. Tipografi
- **Font Utama**: Inter (sans-serif), diambil dari Google Fonts.
- **Ukuran**:
  - Heading: 2rem (H2), 1.5rem (H4), 1.25rem (H5).
  - Body: 1rem (16px).
  - Small text: 0.875rem (14px), 0.75rem (12px).
- **Bobot**: 400 (regular), 500 (medium), 700 (bold).

---

## 4. Komponen UI Utama
### 4.1 Navigasi
- **Navbar sticky-top**, warna latar biru tua, teks putih.
- Logo: ikon laptop + “Karya Notebook”.
- Menu: Katalog (publik), Dashboard (jika login), Logout.
- Responsif: hamburger menu di mobile.

### 4.2 Kartu Produk
- Grid 3 kolom pada desktop, 2 pada tablet, 1 pada mobile.
- Bayangan ringan, border-radius 12px.
- Header gambar (ikon laptop besar), badge status di kanan atas.
- Badge: latar belakang sesuai status (hijau/kuning/merah), teks putih atau gelap.
- Badan: merk (teks kecil, uppercase), nama, spesifikasi singkat (prosesor, RAM, storage, layar), harga merah tebal, stok & kategori.
- Tombol “Lihat Detail” outline.
### 4.2.1 Tombol Aksi di Detail Produk
- **Tersedia**: Tombol hijau "Pesan via WhatsApp" dengan ikon WhatsApp, membuka link `https://wa.me/<nomor>?text=...`.
- **Booked**: Tombol kuning non-aktif bertuliskan "Sedang Dipesan".
- **Terjual**: Tombol merah non-aktif bertuliskan "Terjual".

### 4.3 Tabel Data (Dashboard)
- Tabel dengan border minimalis, header abu-abu terang.
- Baris bergantian warna latar (putih/abu sangat muda saat hover).
- Kolom status menggunakan badge warna.

### 4.4 Form
- Input dengan border abu-abu, fokus biru.
- Label tebal di atas input.
- Tombol submit lebar penuh di mobile, inline di desktop.

### 4.5 Modal
- Modal Bootstrap standar, header dengan judul, body berisi form/list, footer tombol aksi.

### 4.6 Notifikasi
- Toast otomatis muncul di kanan atas (sukses/error) dengan animasi slide in.

---

## 5. Halaman Utama & Layout
### 5.1 Katalog Publik
- Hero section dengan latar gradasi biru gelap, teks putih, dan badge info real-time.
- Filter bar: search input, dropdown status, dropdown kategori (semua dalam satu baris pada desktop).
- Grid produk menggunakan komponen Blade partial yang dapat di-load ulang via AJAX.

### 5.2 Dashboard Admin
- Sidebar vertikal (berubah jadi horizontal tab di mobile) dengan menu: Dashboard, Stok, Produk, Pesanan, Riwayat Stok Masuk.
- Area konten utama: kartu statistik (total stok, produk tersedia, booked, terjual), tabel ringkasan, dan grafik (opsional).

### 5.3 Dashboard Staff
- Mirip admin tanpa sidebar penuh, menu sederhana.
- Fokus pada tabel stok real-time yang diperbarui otomatis.

### 5.4 Alur Visual Pembelian
- Di halaman detail produk, tombol WhatsApp ditempatkan setelah spesifikasi dan harga.
- Di dashboard staff, tombol "Input Pesanan Baru" selalu terlihat di bagian atas halaman pesanan.
- Riwayat pesanan menampilkan status dengan warna yang konsisten (pending: abu-abu, booked: kuning, terjual: hijau, batal: merah pudar).

---

## 6. Prinsip Responsivitas
- Bootstrap 5 grid system.
- Sidebar menjadi bottom tab pada ukuran <768px.
- Tabel menjadi scrollable horizontal pada layar kecil.

---

## 7. Interaksi & Feedback
- Setiap tombol aksi (submit, hapus) menampilkan konfirmasi atau pesan sukses/gagal.
- AJAX polling pada dashboard stok memberikan efek “real-time” tanpa reload.
- Pencarian di katalog menggunakan debounce 400ms untuk mengurangi request.

---

## 8. Aset Visual
- **Ikon**: Font Awesome 6 (gratis).
- **Logo**: Dapat diganti dengan file PNG di folder `public/images/`.

---

## 9. Implementasi Teknis UI
- Framework CSS: Bootstrap 5.3.
- Animasi transisi: CSS `ease 0.2s` untuk hover.
- AJAX: jQuery (sudah include Bootstrap bundle, atau pakai Axios).
- Komponen Blade: `layouts.app`, `partials.produk_grid`.

Dengan mengikuti panduan ini, antarmuka sistem akan konsisten, profesional, dan mudah digunakan oleh ketiga peran pengguna.