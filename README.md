# Save Point PlayStation

Website booking PlayStation per jam berbasis web. Pengguna dapat melihat katalog unit PS4 dan PS5, memilih jadwal bermain, membayar secara online atau tunai di kasir, memesan makanan dan minuman, serta memberi ulasan setelah bermain. Pegawai dan admin mengelola booking, menu, pegawai, absensi, dan pembayaran melalui dashboard masing-masing.

Website ini merupakan Project Akhir mata kuliah Pemrograman Berbasis Platform (PBP) dan sudah terpasang online di **https://savepointplaystation.my.id**.

## Anggota Kelompok

| Nama | NIM | Peran |
| --- | --- | --- |
| Moch. Afriansyah Prasetya | 25051204211 | Backend — booking & pembayaran |
| Muhammad Abiyyu Abrar Hilmi | 25051204202 | Database |
| Akmal Sandy Prayoga | 25051204239 | Frontend |
| Ila Sofiyasari | 25051204248 | Backend/Admin |

## Fitur Utama

### Pengguna

- **Katalog unit** — 8 unit PS4 dan PS5:
  - PS4 Reguler — Rp10.000/jam
  - PS4 VIP Room — Rp17.000/jam
  - PS5 Reguler — Rp15.000/jam
  - PS5 VIP Room — Rp25.000/jam
- **Booking per jam** — pilih unit, tanggal, jam mulai, dan durasi. Sistem menolak jadwal yang bertabrakan dengan booking lain pada unit yang sama. Booking juga dapat dilakukan berkelompok.
- **Akun** — register dan login dengan email, verifikasi kode OTP yang dikirim ke email, Login Google, serta lupa/reset password melalui email.
- **Pembayaran online (Midtrans)** — QRIS, e-wallet (ShopeePay, DANA, OVO), virtual account bank, kartu, dan gerai retail. Pembayaran yang sudah lunas dapat diajukan refund.
- **Pembayaran tunai** — bayar di kasir, termasuk booking walk-in yang dicatat pegawai.
- **Menu makanan & minuman** — keranjang belanja dengan checkout Tunai, QRIS, atau E-Wallet. Jika pembayaran online dibatalkan, item kembali ke keranjang.
- **Poin loyalitas** — poin dari penyewaan dapat ditukar saat booking (1 poin = Rp1).
- **Review & rekomendasi** — beri bintang 1–5 dan ulasan setelah booking selesai; unit terfavorit ditampilkan di halaman utama.
- **Chatbot** — asisten AI (Google Gemini) yang menjawab pertanyaan seputar unit, harga, dan cara sewa berdasarkan data di database.
- **Email otomatis** — konfirmasi booking dan pemberitahuan lain dikirim melalui Brevo.
- **Responsif** — tampilan menyesuaikan desktop dan HP.

### Pegawai

- Kelola booking: konfirmasi, check-in, selesaikan penyewaan, tandai pembayaran tunai lunas, tampilkan QRIS untuk booking walk-in, dan setujui/tolak refund.
- Lihat pesanan menu beserta metode dan status pembayarannya.
- Absensi pegawai.

### Admin

- Dashboard ringkasan: total pesanan, booking menunggu konfirmasi, unit yang sedang disewa, dan pendapatan bulan ini.
- Kelola menu makanan & minuman (tambah, edit, hapus, stok).
- Kelola pegawai.
- Daftar pembayaran gabungan booking dan menu, lengkap dengan filter dan ringkasan total lunas.

## Teknologi

- [Laravel 12](https://laravel.com) (PHP)
- [Tailwind CSS](https://tailwindcss.com)
- [MongoDB Atlas](https://www.mongodb.com/atlas) — database
- [Midtrans](https://midtrans.com) — payment gateway (mode **sandbox**)
- [Brevo](https://www.brevo.com) — pengiriman email
- [Google Gemini](https://ai.google.dev) — chatbot
- Login Google (Laravel Socialite)

## Cara Menjalankan Website (Setup)

### Kebutuhan

- PHP 8.2 atau lebih baru, dengan ekstensi `mongodb`
- [Composer](https://getcomposer.org)
- [Node.js](https://nodejs.org) dan npm
- Akun [MongoDB Atlas](https://www.mongodb.com/atlas) (gratis, tier M0 cukup)

### Langkah

1. Clone repository ini:

   ```bash
   git clone https://github.com/Lynxxxc/pbp-booking-ps.git
   cd pbp-booking-ps
   ```

2. Install dependensi PHP dan JavaScript:

   ```bash
   composer install
   npm install
   npm run build
   ```

3. Salin file konfigurasi dan buat application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Windows (PowerShell), gunakan `copy .env.example .env`.

4. Isi file `.env`. Variabel yang dibutuhkan:

   | Variabel | Keterangan |
   | --- | --- |
   | `APP_NAME` | Nama aplikasi, contoh `Save Point PlayStation` |
   | `APP_URL` | Alamat aplikasi, contoh `http://localhost:8000` |
   | `APP_TIMEZONE` | Zona waktu, gunakan `Asia/Jakarta` |
   | `DB_URI` | Connection string MongoDB Atlas (`mongodb+srv://...`) |
   | `DB_DATABASE` | Nama database, contoh `rental_ps` |
   | `MIDTRANS_SERVER_KEY` | Server key Midtrans (sandbox) |
   | `MIDTRANS_CLIENT_KEY` | Client key Midtrans (sandbox) |
   | `MIDTRANS_SIGNATURE_KEY` | Signature key webhook Midtrans |
   | `MIDTRANS_IS_PRODUCTION` | `false` untuk sandbox |
   | `GOOGLE_CLIENT_ID` | Client ID Login Google |
   | `GOOGLE_CLIENT_SECRET` | Client secret Login Google |
   | `GOOGLE_REDIRECT_URI` | Callback Login Google, contoh `http://localhost:8000/auth/google/callback` |
   | `BREVO_API_KEY` | API key Brevo untuk pengiriman email |
   | `GEMINI_API_KEY` | API key Google Gemini untuk chatbot |

   > Jangan pernah commit file `.env` ke repository. Nilai rahasia di atas hanya disimpan di `.env` lokal/server masing-masing.

5. Jalankan server pengembangan:

   ```bash
   php artisan serve
   ```

   Buka http://localhost:8000 di browser.

### Catatan Pembayaran

Pembayaran Midtrans berjalan dalam mode **sandbox**, jadi tidak ada uang asli yang berpindah. Untuk mencoba pembayaran QRIS, gunakan [QRIS Simulator Midtrans](https://simulator.sandbox.midtrans.com/qris/index). Agar status pembayaran otomatis berubah menjadi lunas, webhook Midtrans harus diarahkan ke:

```
https://<domain>/midtrans/notifikasi
```

## Screenshot

> Screenshot disimpan di folder `docs/screenshots/`. Tambahkan file gambar dengan nama berikut agar tampil di sini.

### Halaman Utama

![Halaman utama Save Point PlayStation](docs/screenshots/beranda.png)

### Katalog Unit

![Katalog unit PS4 dan PS5](docs/screenshots/katalog.png)

### Form Booking

![Form booking PlayStation](docs/screenshots/booking.png)

### Pembayaran

![Pembayaran QRIS dan Midtrans](docs/screenshots/pembayaran.png)

### Menu Makanan & Minuman

![Menu dan pop-up keranjang](docs/screenshots/menu-keranjang.png)

### Dashboard Pegawai

![Dashboard pegawai](docs/screenshots/dashboard-pegawai.png)

### Dashboard Admin

![Dashboard admin](docs/screenshots/dashboard-admin.png)

### Chatbot

![Chatbot Save Point](docs/screenshots/chatbot.png)
