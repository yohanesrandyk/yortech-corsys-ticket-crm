# USER MANUAL
## CorSys — Sistem Manajemen Tiket Support CRM

**Versi Aplikasi**: 1.0  
**Tanggal**: Juni 2026  
**Platform**: Web Browser

---

## DAFTAR ISI

1. [Pendahuluan](#1-pendahuluan)
2. [Persyaratan Sistem](#2-persyaratan-sistem)
3. [Login dan Autentikasi](#3-login-dan-autentikasi)
4. [Navigasi Umum](#4-navigasi-umum)
5. [Panduan per Peran Pengguna](#5-panduan-per-peran-pengguna)
   - 5.1 [Admin](#51-admin)
   - 5.2 [Manager](#52-manager)
   - 5.3 [Engineer / IT Developer](#53-engineer--it-developer)
   - 5.4 [Client](#54-client)
   - 5.5 [Super Client](#55-super-client)
6. [Manajemen Tiket](#6-manajemen-tiket)
7. [Laporan dan Ekspor Data](#7-laporan-dan-ekspor-data)
8. [Integrasi Telegram Bot](#8-integrasi-telegram-bot)
9. [Pengaturan Profil](#9-pengaturan-profil)
10. [Master Data (Admin)](#10-master-data-admin)
11. [Alur Status Tiket](#11-alur-status-tiket)
12. [Pertanyaan Umum (FAQ)](#12-pertanyaan-umum-faq)

---

## 1. Pendahuluan

**CorSys** adalah sistem manajemen tiket support berbasis web yang dirancang untuk mengelola permintaan layanan IT dari klien secara terstruktur dan terukur. Sistem ini mengintegrasikan manajemen tiket, pelacakan kinerja engineer, umpan balik pelanggan, dan pelaporan dalam satu platform terpadu.

### Fitur Utama
- Pembuatan dan pengelolaan tiket support
- Penugasan tiket ke engineer secara bertingkat (handler, checker, backup)
- Pelacakan SLA (Service Level Agreement) berdasarkan prioritas
- Dashboard analitik per peran pengguna
- Ekspor laporan ke format Excel dan PDF
- Notifikasi real-time melalui Telegram Bot
- Sistem penilaian kepuasan pelanggan (1–5 bintang)
- Sistem poin kinerja untuk engineer

---

## 2. Persyaratan Sistem

### Kebutuhan Klien (Browser)
| Komponen | Spesifikasi Minimum |
|---|---|
| Browser | Google Chrome 90+, Mozilla Firefox 88+, Microsoft Edge 90+ |
| Koneksi Internet | Stabil, minimal 1 Mbps |
| Resolusi Layar | Minimal 1280 × 720 piksel |

### Kebutuhan Server
| Komponen | Spesifikasi |
|---|---|
| PHP | 8.1 atau lebih baru |
| Database | MySQL 5.7+ |
| Framework | Laravel 10.x |

---

## 3. Login dan Autentikasi

### 3.1 Cara Login

1. Buka browser dan akses URL aplikasi CorSys.
2. Masukkan **Email** dan **Password** pada form login.
3. Klik tombol **Login**.
4. Sistem akan mengarahkan ke dashboard sesuai peran pengguna.

![Form Login](../public/screenshots/login.png)

> **Catatan**: Jika lupa password, hubungi Administrator sistem untuk reset password.

### 3.2 Cara Logout

1. Klik ikon profil atau nama pengguna di sudut kanan atas.
2. Pilih menu **Logout**.
3. Anda akan diarahkan kembali ke halaman login.

---

## 4. Navigasi Umum

Setelah login, tampilan utama terdiri dari:

| Elemen | Fungsi |
|---|---|
| **Sidebar Kiri** | Menu navigasi utama berdasarkan hak akses peran |
| **Header / Topbar** | Notifikasi, profil pengguna, tombol logout |
| **Area Konten** | Menampilkan halaman yang sedang aktif |

### Menu Sidebar (tampil sesuai peran)
- **Dashboard** — Ringkasan statistik dan metrik performa
- **Tiket** — Daftar, pembuatan, dan pengelolaan tiket
- **Klien** — Manajemen data klien *(Admin)*
- **Proyek** — Manajemen proyek per klien *(Admin/Manager)*
- **Pengguna** — Manajemen akun pengguna *(Admin)*
- **Master Data** — Konfigurasi tipe isu, prioritas, status *(Admin)*
- **Laporan** — Tiket report dan feedback report *(Manager+)*
- **Panduan Telegram** — Setup Telegram Bot

---

## 5. Panduan per Peran Pengguna

### 5.1 Admin

Admin memiliki akses penuh ke seluruh fitur sistem.

**Yang dapat dilakukan Admin:**
- Mengelola semua pengguna (tambah, edit, nonaktifkan)
- Mengelola data klien dan proyek
- Mengonfigurasi master data (tipe isu, prioritas, status, aturan skor)
- Melihat dan mengelola semua tiket
- Mengakses semua laporan dan ekspor data
- Mengatur hak akses (permission) per peran

**Menu utama Admin:**
```
Dashboard → Tiket → Klien → Proyek → Pengguna → Master Data → Laporan
```

---

### 5.2 Manager

Manager berfokus pada pemantauan performa tim dan kepuasan klien.

**Yang dapat dilakukan Manager:**
- Melihat dashboard analitik lengkap
- Memantau semua tiket yang sedang berjalan
- Melihat laporan kinerja engineer (skor, ketepatan waktu)
- Mengakses laporan umpan balik (rating klien)
- Mengekspor laporan ke Excel dan PDF
- Melihat dan mencetak invoice/tagihan

**Dashboard Manager menampilkan:**
- Jumlah tiket selesai tepat waktu, lebih awal, dan terlambat
- Skor kinerja per engineer
- Rata-rata rating kepuasan klien
- Klien dengan rating rendah (< 3 bintang) yang perlu perhatian

---

### 5.3 Engineer / IT Developer

Engineer adalah pengguna yang menangani dan menyelesaikan tiket.

**Yang dapat dilakukan Engineer:**
- Melihat tiket yang ditugaskan kepada mereka
- Memperbarui status tiket (mulai handle, selesai, dll.)
- Menambahkan catatan/history pada tiket
- Mengunggah file bukti pekerjaan (attachment)
- Mendelegasikan tiket ke engineer lain (jika diizinkan)
- Melihat tiket yang perlu dicek (sebagai checker)

**Dashboard Engineer menampilkan:**
- Jumlah tiket yang sedang ditangani
- Tiket yang perlu dicek sebagai checker
- Tiket selesai, tertunda, terlambat, dan ditolak

---

### 5.4 Client

Client adalah pengguna yang mengajukan dan memantau tiket layanan.

**Yang dapat dilakukan Client:**
- Membuat tiket baru
- Memantau status tiket yang diajukan
- Menutup tiket yang sudah selesai dikerjakan
- Mengembalikan tiket jika hasil belum memuaskan (re-handle)
- Memberikan rating kepuasan (1–5 bintang) setelah tiket ditutup

**Dashboard Client menampilkan:**
- Jumlah tiket selesai vs. tiket yang masih berjalan

---

### 5.5 Super Client

Super Client memiliki semua hak akses Client dengan tambahan kemampuan melihat laporan.

**Yang dapat dilakukan Super Client:**
- Semua yang dapat dilakukan Client
- Melihat laporan tiket dan feedback

---

## 6. Manajemen Tiket

### 6.1 Membuat Tiket Baru

1. Klik menu **Tiket** di sidebar.
2. Klik tombol **+ Buat Tiket** (atau **Create Ticket**).
3. Isi formulir tiket:

| Field | Keterangan |
|---|---|
| **Klien** | Pilih klien yang mengajukan tiket |
| **Proyek** | Pilih proyek yang terdampak |
| **Modul** | Pilih modul/komponen yang bermasalah |
| **Tipe Isu** | Jenis masalah (Bug, Enhancement, Dokumentasi, dll.) |
| **Prioritas** | Tingkat urgensi (menentukan SLA waktu penyelesaian) |
| **Judul** | Ringkasan singkat masalah |
| **Deskripsi** | Penjelasan lengkap masalah |
| **Deadline Klien** | Batas waktu yang diminta klien |
| **Handler** | Engineer utama yang menangani |
| **Checker** | Engineer kedua untuk verifikasi (opsional) |
| **Backup Handler** | Engineer cadangan (opsional) |
| **Attachment** | File pendukung (gambar, dokumen, dll.) |

4. Klik **Simpan** untuk membuat tiket.

---

### 6.2 Melihat Daftar Tiket

1. Klik menu **Tiket** di sidebar.
2. Gunakan filter berikut untuk menyaring tiket:

| Filter | Keterangan |
|---|---|
| **Status** | Filter berdasarkan status tiket |
| **Prioritas** | Filter berdasarkan tingkat urgensi |
| **Klien** | Filter berdasarkan klien tertentu |
| **Engineer** | Filter berdasarkan handler/checker |
| **Rentang Tanggal** | Filter berdasarkan periode waktu |

3. Klik pada nomor/judul tiket untuk membuka detail tiket.

---

### 6.3 Memperbarui Status Tiket

Perubahan status dilakukan melalui halaman detail tiket. Setiap perubahan status terekam dalam riwayat (history) tiket.

**Alur umum status tiket:**

```
Open → On Handle → Done IT → Closed
```

Untuk detail alur status, lihat [Bagian 11](#11-alur-status-tiket).

---

### 6.4 Menambahkan Catatan / History

1. Buka detail tiket.
2. Scroll ke bagian **Tambah History**.
3. Isi deskripsi pembaruan atau catatan.
4. Unggah attachment jika diperlukan.
5. Klik **Simpan History**.

---

### 6.5 Menutup Tiket (Client)

1. Buka detail tiket yang statusnya sudah **Done IT**.
2. Klik tombol **Tutup Tiket**.
3. Berikan rating kepuasan (1–5 bintang).
4. Tambahkan komentar opsional.
5. Klik **Konfirmasi**.

> **Catatan**: Jika hasil pekerjaan belum memuaskan, klik **Kembalikan** untuk mengirim tiket kembali ke engineer (re-handle).

---

### 6.6 Mencetak Invoice Tiket

1. Buka detail tiket.
2. Klik tombol **Cetak Invoice / PDF**.
3. Dokumen PDF akan diunduh atau dibuka di tab baru.

---

## 7. Laporan dan Ekspor Data

### 7.1 Laporan Tiket

1. Klik menu **Laporan → Tiket Report**.
2. Tentukan rentang tanggal laporan.
3. Terapkan filter tambahan jika diperlukan (klien, status, engineer).
4. Klik **Tampilkan** untuk melihat data.
5. Untuk mengekspor:
   - Klik **Export Excel** untuk file `.xlsx`
   - Klik **Export PDF** untuk file `.pdf`

**Informasi yang ditampilkan:**
- Nomor tiket, klien, proyek, modul
- Tipe isu dan prioritas
- Status dan tanggal penyelesaian
- Handler yang menangani
- Ketepatan waktu (tepat waktu, lebih awal, terlambat)

---

### 7.2 Laporan Feedback / Kepuasan Klien

1. Klik menu **Laporan → Feedback Report**.
2. Tentukan rentang tanggal.
3. Lihat ringkasan rating kepuasan per klien dan per engineer.
4. Ekspor ke Excel atau PDF sesuai kebutuhan.

**Informasi yang ditampilkan:**
- Rating rata-rata per klien
- Rating per tiket dengan komentar klien
- Klien dengan rating rendah (perlu tindak lanjut)

---

## 8. Integrasi Telegram Bot

CorSys menyediakan Telegram Bot untuk notifikasi real-time dan operasi tiket melalui chat Telegram.

### 8.1 Menghubungkan Akun Telegram

1. Buka aplikasi **Telegram** di ponsel Anda.
2. Cari bot CorSys (nama bot tersedia di menu **Panduan Telegram** di aplikasi).
3. Ketik `/start` untuk memulai.
4. Ketik `/link email@anda.com` (ganti dengan email akun CorSys Anda).
5. Bot akan mengirimkan konfirmasi jika berhasil terhubung.

### 8.2 Perintah Telegram Bot

| Perintah | Fungsi | Tersedia untuk |
|---|---|---|
| `/start` | Memulai bot | Semua |
| `/link [email]` | Menghubungkan akun | Semua |
| `/unlink` | Memutus koneksi akun | Semua |
| `/newticket` | Membuat tiket baru via Telegram | Client |
| `/mytickets` | Melihat daftar tiket yang ditugaskan | Engineer |
| `/status` | Cek status tiket terakhir | Semua |
| `/cancel` | Membatalkan operasi yang sedang berjalan | Semua |

### 8.3 Notifikasi Otomatis

Setelah akun terhubung, Anda akan menerima notifikasi Telegram untuk:
- Tiket baru yang ditugaskan (Engineer)
- Pembaruan status tiket (Client)
- Tiket yang dikembalikan untuk re-handle (Engineer)
- Permintaan rating kepuasan setelah tiket selesai (Client)

### 8.4 Memutus Koneksi Telegram

1. Di chat Telegram bot, ketik `/unlink`.
2. Konfirmasi pemutusan.
3. Atau melalui aplikasi web: **Profil → Edit Profil → Hapus Telegram**.

---

## 9. Pengaturan Profil

### 9.1 Melihat dan Mengedit Profil

1. Klik ikon profil atau nama pengguna di pojok kanan atas.
2. Pilih **Profil** atau **Edit Profil**.
3. Perbarui informasi berikut sesuai kebutuhan:

| Field | Keterangan |
|---|---|
| **Nama** | Nama lengkap pengguna |
| **Email** | Alamat email (digunakan untuk login) |
| **No. Telepon** | Nomor telepon kontak |
| **Foto Profil / Avatar** | Unggah foto profil |

4. Klik **Simpan Perubahan**.

### 9.2 Mengganti Password

> Untuk keamanan, penggantian password dilakukan melalui Administrator. Hubungi Admin jika perlu reset password.

---

## 10. Master Data (Admin)

Menu Master Data hanya tersedia untuk **Admin**. Digunakan untuk mengonfigurasi referensi data yang dipakai dalam tiket.

### 10.1 Tipe Isu (Issue Types)

Mengelola kategori jenis masalah pada tiket.

1. Klik **Master Data → Tipe Isu**.
2. Klik **+ Tambah** untuk menambahkan tipe baru.
3. Isi nama tipe isu dan status otorisasi (apakah memerlukan persetujuan).
4. Klik **Simpan**.

**Contoh tipe isu:** Bug, Enhancement, Dokumentasi, Pertanyaan, Instalasi.

---

### 10.2 Prioritas (Priorities)

Mengelola tingkat urgensi tiket beserta SLA-nya.

1. Klik **Master Data → Prioritas**.
2. Klik **+ Tambah** untuk menambahkan prioritas baru.
3. Isi:

| Field | Keterangan |
|---|---|
| **Nama** | Nama prioritas (mis. Critical, High, Medium, Low) |
| **Waktu Respons** | SLA waktu respons pertama (jam) |
| **Waktu Resolusi** | SLA waktu penyelesaian (jam) |
| **Warna** | Kode warna untuk tampilan label |
| **Pengali Skor** | Bobot poin kinerja engineer untuk prioritas ini |

---

### 10.3 Status Tiket (Statuses)

Mengelola tahapan status dalam alur tiket.

1. Klik **Master Data → Status**.
2. Tambah, edit, atau hapus status sesuai kebutuhan alur bisnis.

---

### 10.4 Aturan Skor (Score Rules)

Mengelola sistem poin kinerja engineer berdasarkan ketepatan penyelesaian tiket.

1. Klik **Master Data → Aturan Skor**.
2. Atur poin untuk kategori:
   - Selesai lebih awal dari deadline
   - Selesai tepat waktu
   - Selesai terlambat
   - Aktivitas pengecekan (checker)

---

### 10.5 Manajemen Pengguna

1. Klik **Pengguna** di sidebar.
2. Daftar semua pengguna ditampilkan.
3. Klik **+ Tambah Pengguna** untuk mendaftarkan akun baru.
4. Isi nama, email, password, dan peran (role).
5. Klik **Simpan**.

Untuk menonaktifkan pengguna, klik ikon edit dan ubah status menjadi nonaktif.

---

### 10.6 Manajemen Klien

1. Klik **Klien** di sidebar.
2. Klik **+ Tambah Klien** untuk mendaftarkan klien baru.
3. Isi informasi:

| Field | Keterangan |
|---|---|
| **Nama Klien** | Nama perusahaan/organisasi |
| **Alamat** | Alamat lengkap |
| **Area** | Wilayah/kota |
| **Telepon** | Nomor kontak |
| **Email** | Alamat email klien |
| **Website** | URL website klien |
| **Logo** | Upload logo perusahaan |
| **Grup Klien** | Kategori kelompok klien |
| **Tanggal MOU** | Tanggal perjanjian layanan |

---

### 10.7 Manajemen Proyek

1. Klik **Proyek** di sidebar.
2. Klik **+ Tambah Proyek** untuk membuat proyek baru.
3. Pilih klien yang terkait, isi nama proyek, deskripsi, dan owner proyek.
4. Tambahkan modul-modul di dalam proyek.

---

## 11. Alur Status Tiket

Berikut adalah alur standar status tiket dalam sistem CorSys:

```
┌─────────┐
│  OPEN   │  ← Tiket baru dibuat oleh Client atau Admin
└────┬────┘
     │ Engineer menerima dan mulai menangani
     ▼
┌───────────┐
│ ON HANDLE │  ← Engineer sedang mengerjakan tiket
└─────┬─────┘
      │ Engineer selesai mengerjakan
      ▼
┌─────────┐
│ DONE IT │  ← Menunggu konfirmasi dari Client
└────┬────┘
     │
     ├─── Client puas → Memberikan rating → CLOSED ✓
     │
     └─── Client tidak puas → Re-handle → ON HANDLE (kembali)
```

### Penjelasan Status

| Status | Keterangan |
|---|---|
| **Open** | Tiket baru, belum ada engineer yang menangani |
| **On Handle** | Engineer sedang aktif mengerjakan tiket |
| **Done IT** | Engineer menyatakan selesai, menunggu konfirmasi klien |
| **Closed** | Tiket ditutup dan selesai sepenuhnya |

### Keterlambatan dan Overdue

Jika tiket belum diselesaikan melampaui deadline internal atau deadline klien, sistem akan menandai tiket sebagai **Overdue**. Status ini mempengaruhi skor kinerja engineer.

---

## 12. Pertanyaan Umum (FAQ)

**Q: Saya tidak bisa login. Apa yang harus dilakukan?**  
A: Pastikan email dan password yang dimasukkan benar. Jika masih gagal, hubungi Administrator untuk reset password.

---

**Q: Siapa yang bisa membuat tiket?**  
A: Client, Super Client, dan Admin dapat membuat tiket. Engineer membuat tiket hanya jika mendapat izin dari Admin.

---

**Q: Bagaimana cara mengetahui SLA tiket saya?**  
A: SLA ditentukan berdasarkan **Prioritas** tiket. Lihat kolom deadline di halaman detail tiket atau tanyakan kepada Admin mengenai konfigurasi SLA per prioritas.

---

**Q: Apakah saya bisa melampirkan file ke tiket?**  
A: Ya. Anda dapat mengunggah file (gambar, dokumen, dll.) saat membuat tiket atau menambahkan history tiket.

---

**Q: Bagaimana cara menghubungi engineer yang menangani tiket saya?**  
A: Nama engineer tercantum di halaman detail tiket. Anda juga dapat menambahkan catatan pada tiket agar engineer menerima notifikasi.

---

**Q: Rating kepuasan diberikan kapan?**  
A: Rating diberikan oleh Client saat menutup tiket yang sudah berstatus **Done IT**. Rating berkisar 1 (sangat tidak puas) hingga 5 (sangat puas).

---

**Q: Apakah riwayat perubahan tiket tersimpan?**  
A: Ya. Setiap perubahan status dan catatan yang ditambahkan tersimpan dalam **History Tiket** dan dapat dilihat di halaman detail tiket.

---

**Q: Bagaimana jika Telegram Bot tidak merespons perintah saya?**  
A: Pastikan akun Telegram Anda sudah terhubung dengan perintah `/link email@anda.com`. Jika masih bermasalah, hubungi Administrator.

---

**Q: Bisakah satu tiket ditangani oleh lebih dari satu engineer?**  
A: Ya. Sistem mendukung hingga tiga penugasan: **Handler** (pengerjaan utama), **Checker** (verifikasi), dan **Backup Handler** (cadangan).

---

*Dokumen ini merupakan panduan penggunaan aplikasi CorSys Ticket Support CRM. Untuk bantuan lebih lanjut, hubungi tim Administrator sistem.*
