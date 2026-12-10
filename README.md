  # 🚌 Penjualan dan Restorasi Bus 🛠️


Muhammad Daffa Firmansyah      		    (25051204219)

Achmad Zidan Firmansyah            		(25051204142)

M. Fahrizal haqq            		      (25051204099)

Mochammad Afrizal Santoso             (25051204233)

---
## 📖 Deskripsi Project

Dafazi Trans adalah aplikasi web berbasis PHP dan MySQL yang dirancang untuk mengelola penjualan unit bus serta layanan jasa restorasi bus secara terintegrasi. Aplikasi ini mempermudah calon pelanggan dalam menelusuri katalog armada yang tersedia, mengajukan pemesanan atau permintaan restorasi, hingga melakukan konfirmasi pembayaran secara online, sekaligus menyediakan panel administrasi bagi pengelola untuk mengawasi data unit dan memverifikasi transaksi pelanggan.

---
<img src="Screenshot%202026-12-10%20154056.png" width="100%">

<img src="Screenshot%202026-12-10%20154111.png" width="100%">


## ✨ Fitur Utama

### 👤 1. Pelanggan (User)

| Fitur | Deskripsi |
|---|---|
| 🔐 **Autentikasi Pengguna** | Registrasi, login, logout, dan pengelolaan profil pengguna. |
| 🚌 **Katalog Bus** | Menampilkan daftar bus beserta detail spesifikasi, harga, dan foto, dilengkapi fitur pencarian, filter, dan pengurutan. |
| ⚖️ **Perbandingan Bus** | Membandingkan spesifikasi beberapa bus untuk membantu pelanggan menentukan pilihan. |
| ❤️ **Wishlist** | Menyimpan daftar bus favorit yang ingin dilihat atau dipesan. |
| 📝 **Pemesanan Bus** | Melakukan pemesanan bus dengan pilihan jumlah unit, warna, dan fasilitas tambahan. |
| 💳 **Simulasi Pembiayaan** | Menghitung estimasi uang muka (DP) dan cicilan berdasarkan tenor serta bunga. |
| 🔧 **Layanan Restorasi** | Melihat layanan restorasi bodi bus beserta kalkulator estimasi biaya dan waktu pengerjaan. |
| 📋 **Pengajuan Restorasi** | Mengajukan layanan restorasi dengan mengisi informasi bus, kondisi kerusakan, foto, dan jadwal survei. |
| 📊 **Monitoring Restorasi** | Melihat estimasi biaya, menyetujui atau menolak penawaran, serta memantau progres pengerjaan. |
| 💰 **Pembayaran dan Invoice** | Melakukan pembayaran, mengunggah bukti transfer, melihat status pembayaran, dan mengakses invoice. |
| 🖼️ **Galeri Restorasi** | Melihat dokumentasi hasil restorasi bus sebelum dan sesudah pengerjaan. |
| 📜 **Riwayat Transaksi** | Melihat riwayat pemesanan bus, pengajuan restorasi, dan pembayaran. |

### 🛡️ 2. Administrator (Admin)

| Fitur | Deskripsi |
|---|---|
| 📊 **Dashboard Admin** | Menampilkan ringkasan data penjualan, pesanan, pembayaran, dan pengajuan restorasi. |
| 🚌 **Manajemen Data Bus** | Menambah, melihat, mengubah, dan menghapus data bus. |
| 🗂️ **Manajemen Kategori** | Mengelola kategori bus yang tersedia dalam sistem. |
| 🔧 **Manajemen Layanan Restorasi** | Mengelola jenis layanan, harga awal, dan estimasi waktu pengerjaan. |
| 📦 **Manajemen Pesanan** | Memantau dan mengelola transaksi pemesanan bus. |
| 🛠️ **Manajemen Restorasi** | Mengelola pengajuan, menentukan estimasi biaya, mengatur jadwal, dan memperbarui progres pengerjaan restorasi. |
| ✅ **Verifikasi Pembayaran** | Memeriksa bukti pembayaran serta menerima atau menolak pembayaran pelanggan. |
| 🖼️ **Manajemen Galeri** | Menambahkan dan menghapus dokumentasi hasil restorasi. |
| 👥 **Manajemen Pengguna** | Melihat dan mengelola data akun pelanggan. |
| 📈 **Laporan Transaksi** | Melihat laporan penjualan bus dan pengajuan restorasi berdasarkan periode tertentu serta mengekspor laporan pesanan ke format CSV. |

---

## ▶️ Cara Menjalankan Project

### Prasyarat
- PHP 8.2.12 
- Web Server Apache 
- Node.js dan npm
- MySQL/MariaDB


### Instalasi & Menjalankan

```bash
1. Clone repository
git clone https://github.com/daffafirmansyah12/penjualan-bus-restorasi.git cd penjualan-bus-restorasi
2. Install dependencies
npm install
3. Setup environment (salin .env.example ke .env, lalu sesuaikan konfigurasi database)
Buka file config/database.php dan config/config.php, lalu sesuaikan kredensial koneksi database lokal (host: localhost, user: root, password: "") serta BASE_URL sesuai nama folder di htdocs. 
4. Migrasi database (dan seeder jika ada)
Buat database baru di phpMyAdmin, kemudian impor file .sql yang tersedia di dalam folder database/ ke dalam database tersebut. 
5. Jalankan aplikasi
npm run build
6. Aplikasi dapat diakses di https://sandybrown-cassowary-513341.hostingersite.com/

```


---

## 🏗️ Implementasi Materi PBP 

Project ini dibangun di atas konsep PBP yang saling melengkapi.

---

