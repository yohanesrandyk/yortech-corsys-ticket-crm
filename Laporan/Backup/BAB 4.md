# BAB IV ANALISIS DAN PEMBAHASAN

## 4.1 Profil Organisasi

Objek penelitian pada tugas akhir ini adalah PT Intisoft Mitra Sejahtera, sebuah perusahaan teknologi informasi yang bergerak di bidang solusi perbankan dan keuangan digital. Perusahaan ini dikenal melalui produk unggulannya, **CorSys** (Core Banking System), yang digunakan oleh berbagai institusi keuangan di Indonesia. Website resmi perusahaan dapat diakses melalui [https://corsys.co.id](https://corsys.co.id).

PT Intisoft Mitra Sejahtera berdiri sejak tahun 2000 dan telah berkiprah lebih dari dua dekade dalam dunia teknologi informasi di Indonesia. Dengan pengalaman lebih dari 22 tahun, perusahaan telah melayani lebih dari 51 klien aktif dari segmen institusi keuangan, termasuk BPR (Bank Perkreditan Rakyat), BPRS (Bank Pembiayaan Rakyat Syariah), Bank Umum, Koperasi, dan Multifinance. Perusahaan mencatatkan uptime sistem sebesar 99,9% dan didukung oleh lebih dari 22 mitra teknologi.

Bisnis utama perusahaan meliputi:

1. Core Banking System (CBS) — solusi perbankan terintegrasi yang mencakup pengelolaan transaksi, rekening, dan pelaporan.
2. Mobile Banking — layanan perbankan digital berbasis aplikasi untuk nasabah institusi klien.
3. Loan Origination — sistem manajemen pengajuan dan persetujuan kredit.
4. Core Supply Chain Management — pengelolaan rantai pasok untuk institusi keuangan.
5. API Connection — integrasi antarsistem melalui antarmuka pemrograman aplikasi.
6. Virtual Account — sistem rekening virtual untuk pengelolaan pembayaran.
7. Interbank Transfer — layanan transfer antar bank.
8. e-KYC / Digital Customer Registration — pendaftaran nasabah secara digital berbasis verifikasi identitas.

Produk unggulan yang menjadi inti bisnis adalah **CorSys Core Banking System**, yang dirancang dengan tagline *"Built for clarity, compliance, and controlled growth"*. Produk ini mencakup 15 modul pendukung yang terintegrasi untuk memenuhi kebutuhan operasional institusi keuangan secara menyeluruh. Layanan support pasca implementasi menjadi titik kontak utama antara PT Intisoft Mitra Sejahtera dengan kliennya, sehingga pengelolaan tiket support yang terstruktur menjadi kebutuhan operasional yang krusial.

Visi perusahaan adalah menjadi mitra solusi teknologi informasi terpercaya bagi dunia usaha Indonesia, khususnya di bidang teknologi finansial dan perbankan. Misi perusahaan adalah menyediakan solusi teknologi perbankan yang handal, menjaga kualitas layanan purnajual secara konsisten, serta mendukung pertumbuhan institusi keuangan klien melalui inovasi digital yang berkelanjutan.

Struktur organisasi PT Intisoft Mitra Sejahtera yang relevan dengan penelitian ini dapat digambarkan sebagai berikut.

![Struktur Organisasi PT Intisoft Mitra Sejahtera](Diagram/bab4-struktur-organisasi.png)

**Gambar 4.1 Struktur Organisasi PT Intisoft Mitra Sejahtera yang Relevan dengan Penelitian**

Berdasarkan diagram di atas, struktur internal perusahaan terdiri atas:

1. `Direksi`, berada di puncak hierarki organisasi dan bertanggung jawab terhadap arah strategis perusahaan, hubungan dengan mitra, serta pengawasan seluruh unit operasional.
2. `Project Manager (1 sampai n)`, masing-masing bertanggung jawab terhadap pengawasan layanan support untuk proyek atau tim yang dikelolanya, termasuk evaluasi kinerja staff, monitoring penyelesaian tiket, dan analisis kepuasan pelanggan. Setiap Project Manager membawahi satu atau lebih Staff. Dalam sistem, jabatan ini dipetakan ke peran **Manager**.
3. `Admin`, bertanggung jawab terhadap pengelolaan master data, pengguna, referensi sistem, dan kontrol administratif aplikasi. Admin berada langsung di bawah Direksi dan bersifat lintas proyek.
4. `Staff (1 sampai n)`, berada di bawah masing-masing Project Manager dan bertanggung jawab terhadap analisis masalah teknis, penanganan tiket, pengecekan hasil, serta dokumentasi perbaikan sistem. Dalam sistem, jabatan ini dipetakan ke peran **Engineer** dan menjalankan proses penugasan maupun penyelesaian tiket melalui aplikasi web.

Selain struktur internal di atas, terdapat dua pihak eksternal dari sisi klien yang berinteraksi langsung dengan sistem:

5. `Super Client`, merupakan kontak utama perusahaan klien (institusi keuangan) yang memiliki akses untuk memantau seluruh tiket perusahaannya, membuat tiket baru atas nama perusahaan, serta memberikan persetujuan atau penolakan atas hasil penyelesaian tiket.
6. `Client`, merupakan pengguna operasional dari sisi klien yang menyampaikan keluhan, permintaan perubahan, dan melakukan evaluasi atas layanan yang diterima. Client yang menghubungkan akun Telegram dapat membuat tiket, memeriksa status tiket terakhir, menutup atau mengembalikan tiket, serta memberikan rating penilaian melalui bot.

Wewenang dan tanggung jawab masing-masing pihak dalam sistem adalah:

1. Project Manager (Manager) memiliki wewenang memantau dashboard kinerja, laporan tiket, invoice manday, laporan kepuasan pelanggan, dan progres kerja tim support.
2. Admin memiliki wewenang mengelola data client, project, module, user, issue type, dan referensi status sistem.
3. Staff (Engineer) memiliki tanggung jawab menjalankan proses penanganan tiket sesuai target waktu kerja.
4. Super client dan client memiliki wewenang memantau perkembangan tiket serta memberikan persetujuan, penolakan, dan penilaian rating atas hasil penyelesaian.

## 4.2 Analisis Sistem Berjalan

### 4.2.1 Analisis Proses Bisnis

Sebelum sistem usulan diterapkan, proses layanan support umumnya berlangsung secara manual melalui beberapa media komunikasi, seperti pesan instan, telepon, dan email. Pelanggan menyampaikan keluhan kepada pihak internal, kemudian petugas internal meneruskan informasi tersebut kepada engineer yang tersedia. Selanjutnya, engineer melakukan perbaikan dan memberikan kabar perkembangan melalui media komunikasi yang sama.

Permasalahan pada proses bisnis berjalan adalah tidak adanya media tunggal yang menyimpan nomor tiket, histori penanganan, status, prioritas, dan bukti penyelesaian. Akibatnya, pelanggan harus bertanya ulang untuk mengetahui progres, sedangkan manager kesulitan memonitor pekerjaan yang belum selesai atau yang melewati target.

Activity diagram proses bisnis berjalan dapat digambarkan sebagai berikut.

![Activity Diagram Proses Bisnis Berjalan](Diagram/bab4-activity-proses-berjalan.mmd)

**Gambar 4.2 Activity Diagram Proses Bisnis Berjalan**

### 4.2.2 Analisis Masalah

Berdasarkan proses bisnis yang berjalan, masalah utama yang dihadapi organisasi adalah sebagai berikut.

1. Koordinasi antarpetugas masih bergantung pada komunikasi manual.
2. Alur penanganan tiket belum memiliki standar yang baku dari pembuatan hingga penyelesaian.
3. Data histori, prioritas, dan bukti penyelesaian belum terdokumentasi secara konsisten.
4. Informasi layanan tersebar di banyak media sehingga sulit ditelusuri.
5. Dashboard kinerja dan laporan manajerial belum tersedia secara memadai.

Fishbone diagram untuk menggambarkan akar masalah adalah sebagai berikut.

![Fishbone Diagram Analisis Masalah](Diagram/bab4-fishbone-analisis-masalah.mmd)

**Gambar 4.3 Fishbone Diagram Analisis Masalah**

### 4.2.3 Identifikasi Kebutuhan

Rangkuman hasil analisis kebutuhan sistem disajikan sebagai berikut.

1. Kebutuhan: Pencatatan tiket terpusat.
   Masalah: Keluhan pelanggan tersebar di banyak media dan sulit ditelusuri.
   Usulan: Sistem menyediakan form pembuatan tiket dengan nomor unik, proyek, modul, jenis tiket, deskripsi, dan lampiran.

2. Kebutuhan: Monitoring status penanganan tiket.
   Masalah: Pelanggan dan manager tidak dapat melihat progres tiket secara real time.
   Usulan: Sistem menyediakan perubahan status bertahap, histori aktivitas, dan tampilan detail tiket.

3. Kebutuhan: Pengendalian prioritas dan penanggung jawab.
   Masalah: Tidak ada klasifikasi urgensi dan penugasan yang terdokumentasi.
   Usulan: Sistem menyediakan priority, status workflow, dan pencatatan handler atau checker.

4. Kebutuhan: Laporan operasional dan manajerial.
   Masalah: Manager sulit mengevaluasi performa layanan dan penggunaan manday.
   Usulan: Sistem menyediakan dashboard, laporan tiket, dan invoice manday.

5. Kebutuhan: Pengelolaan data master.
   Masalah: Data client, project, module, user, dan referensi sistem belum dikelola secara terpusat.
   Usulan: Sistem menyediakan menu master data khusus admin.

6. Kebutuhan: Laporan kepuasan pelanggan dan retensi.
   Masalah: Manajemen tidak memiliki data agregat mengenai tingkat kepuasan klien berdasarkan penilaian tiket yang diselesaikan, sehingga klien yang berisiko berpindah tidak dapat diidentifikasi secara proaktif.
   Usulan: Sistem menyediakan laporan kepuasan pelanggan yang menampilkan rata-rata rating per klien per periode waktu disertai indikator status kepuasan, serta retention dashboard yang menyoroti client berisiko, watch list, dan kontrak mandays yang segera berakhir.

### 4.2.4 Business Model Canvas

Business Model Canvas digunakan untuk memperlihatkan keterkaitan antara layanan support PT Intisoft Mitra Sejahtera dengan rancangan sistem CRM yang diusulkan. Fokus utamanya adalah memperkuat tahap `retain` melalui layanan purnajual yang lebih terukur, transparan, dan responsif.

| Elemen | Penjelasan pada Sistem yang Diusulkan |
| --- | --- |
| Customer Segments | Klien institusi keuangan pengguna produk CorSys, terdiri dari kontak utama perusahaan (super client) dan pengguna operasional (client) |
| Value Propositions | Penanganan tiket terstruktur, histori layanan terdokumentasi, transparansi progres, evaluasi kepuasan berbasis rating, dan identifikasi dini klien berisiko churn |
| Channels | Aplikasi web CorSys Ticket Support CRM, Telegram Bot, dan komunikasi tindak lanjut oleh tim support |
| Customer Relationships | Layanan support berkelanjutan, notifikasi update tiket, konfirmasi penyelesaian, dan pengukuran kepuasan pelanggan |
| Revenue Streams | Pendapatan maintenance, support berbayar berdasarkan overused mandays, dan peluang perpanjangan kontrak melalui peningkatan retensi |
| Key Resources | Data klien, data project dan module, engineer support, infrastruktur aplikasi web, basis data, dan integrasi Telegram Bot |
| Key Activities | Pencatatan tiket, penugasan engineer, pembaruan status, pengelolaan mandays, penyusunan laporan, dan evaluasi kepuasan klien |
| Key Partners | Klien perusahaan, tim internal support, pengelola infrastruktur TI, dan penyedia layanan Telegram Bot API |
| Cost Structure | Biaya pengembangan dan pemeliharaan aplikasi, infrastruktur server, tenaga support, dan monitoring layanan |

### 4.2.5 Aturan Bisnis

Aturan bisnis utama yang diterapkan pada sistem usulan adalah sebagai berikut.

1. Setiap tiket harus terkait dengan satu project, satu module, dan satu jenis issue yang valid.
2. Nomor tiket dibuat otomatis dan harus unik agar histori layanan dapat ditelusuri dengan konsisten.
3. Client hanya dapat melihat tiket yang dibuatnya sendiri, sedangkan super client dapat melihat seluruh tiket yang terkait dengan perusahaannya.
4. Ticket yang masih `Open` atau `Re-handle` hanya dapat diambil atau ditugaskan oleh pihak internal sesuai hak akses perannya.
5. Perubahan status tiket harus mengikuti alur flow yang valid, sehingga pengguna tidak dapat melompati tahapan secara sembarang.
6. Setiap perubahan penting pada tiket wajib menghasilkan histori aktivitas agar audit trail tetap terjaga.
7. Lampiran dapat ditambahkan saat pembuatan tiket maupun saat pembaruan tiket sebagai bukti atau informasi pendukung.
8. Ticket yang telah berstatus `Done IT` hanya dapat ditutup atau dikembalikan untuk `Re-handle` oleh client atau super client.
9. Rating kepuasan hanya dapat diberikan setelah tiket ditutup, baik melalui aplikasi web maupun melalui notifikasi Telegram.
10. Penghitungan invoice mandays hanya dilakukan pada penggunaan support yang melebihi kuota kontrak dan belum pernah di-invoice sebelumnya.
11. Laporan SLA breach hanya menampilkan tiket yang melewati target SLA sesuai parameter filter periode dan hak akses pengguna.
12. Retention dashboard hanya dapat diakses pihak manajerial internal karena berisi informasi risiko churn dan rekomendasi tindak lanjut klien.

## 4.3 Perancangan Sistem Usulan

### 4.3.1 Model Sistem

#### 4.3.1.1 Use Case Diagram

Use case utama pada sistem meliputi login, melihat dashboard, mengelola profil, membuat tiket, melihat daftar tiket, melihat detail tiket, memperbarui status tiket, mengunggah lampiran bukti, menutup atau mengembalikan tiket, melihat laporan tiket, melihat laporan kepuasan pelanggan, melihat invoice mandays, melihat laporan SLA breach, melihat retention dashboard, serta membuat tiket dan merespons notifikasi via Telegram.

![Use Case Diagram](Diagram/bab4-usecase-diagram.mmd)

**Gambar 4.4 Use Case Diagram**

#### 4.3.1.2 Use Case Narrative

Deskripsi use case utama disajikan sebagai berikut.

**Tabel 4.1 Use Case Narrative: Login**

| Elemen | Use Case 1 |
| --- | --- |
| Nama Use Case | Login |
| Aktor | Admin, Manager, Engineer, Super Client, Client |
| Tujuan | Memberikan akses ke sistem sesuai kredensial dan peran pengguna |
| Prasyarat | Pengguna telah terdaftar pada sistem |
| Alur Utama | Pengguna membuka halaman login, memasukkan email dan kata sandi, sistem memverifikasi data, lalu mengarahkan pengguna ke dashboard |
| Alur Alternatif | Jika data salah, sistem menampilkan pesan gagal login |
| Hasil Akhir | Sesi login aktif dan pengguna masuk ke sistem |

**Tabel 4.2 Use Case Narrative: Buat Tiket**

| Elemen | Use Case 2 |
| --- | --- |
| Nama Use Case | Buat Tiket |
| Aktor | Client, Admin |
| Tujuan | Mencatat keluhan, permintaan perubahan, atau konsultasi ke dalam nomor tiket resmi |
| Prasyarat | Pengguna sudah login dan memiliki hak akses `ticket.create` |
| Alur Utama | Pengguna memilih proyek, modul, jenis tiket, mengisi subjek dan deskripsi, menambahkan lampiran bila ada, lalu menyimpan data |
| Alur Alternatif | Jika data wajib belum lengkap, sistem menolak penyimpanan dan menampilkan validasi |
| Hasil Akhir | Tiket baru tersimpan dengan nomor tiket otomatis dan histori awal tercatat |

**Tabel 4.3 Use Case Narrative: Update Status Tiket**

| Elemen | Use Case 3 |
| --- | --- |
| Nama Use Case | Update Status Tiket |
| Aktor | Engineer, Manager, Admin |
| Tujuan | Memperbarui progres penanganan tiket dan mencatat histori aktivitas |
| Prasyarat | Pengguna sudah login dan memiliki hak akses `ticket.update` |
| Alur Utama | Pengguna membuka detail tiket, mengubah status, menambahkan keterangan, dan mengunggah bukti bila diperlukan |
| Alur Alternatif | Jika pengguna tidak berhak melakukan perubahan, sistem menolak proses |
| Hasil Akhir | Status tiket, histori, dan lampiran bukti diperbarui |

**Tabel 4.4 Use Case Narrative: Tutup atau Kembalikan Tiket**

| Elemen | Use Case 4 |
| --- | --- |
| Nama Use Case | Tutup atau Kembalikan Tiket |
| Aktor | Client, Super Client |
| Tujuan | Memberikan keputusan akhir atas hasil penanganan tiket yang telah selesai |
| Prasyarat | Pengguna sudah login, tiket berstatus Done IT |
| Alur Utama | Pengguna membuka detail tiket, memilih tutup tiket dan memberi rating, atau mengembalikan tiket untuk re-handle dengan memberikan alasan |
| Alur Alternatif | Jika tiket dikembalikan, status berubah menjadi `Re-handle` dan manager dapat menugaskan ulang |
| Hasil Akhir | Tiket tertutup dengan rating tersimpan, atau tiket kembali ke alur penanganan |

**Tabel 4.5 Use Case Narrative: Lihat Laporan Kepuasan Pelanggan**

| Elemen | Use Case 5 |
| --- | --- |
| Nama Use Case | Lihat Laporan Kepuasan Pelanggan |
| Aktor | Manager, Admin, Super Client |
| Tujuan | Menampilkan rata-rata rating kepuasan per klien beserta distribusi nilai rating dan indikator status kepuasan sebagai dasar keputusan retensi klien |
| Prasyarat | Pengguna sudah login dan memiliki hak akses `report.view` |
| Alur Utama | Pengguna membuka halaman Kepuasan Pelanggan, memilih filter periode dan klien, sistem menampilkan tabel ringkasan per klien dengan rata-rata rating, jumlah tiket dinilai, distribusi rating, dan status kepuasan |
| Alur Alternatif | Jika belum ada tiket dengan rating dalam periode yang dipilih, sistem menampilkan pesan data kosong |
| Hasil Akhir | Data kepuasan pelanggan per klien ditampilkan beserta indikator warna: hijau (Puas, rata-rata ≥ 4), kuning (Cukup, rata-rata ≥ 3), merah (Perlu Perhatian, rata-rata < 3) |

**Tabel 4.6 Use Case Narrative: Buat Tiket via Telegram**

| Elemen | Use Case 6 |
| --- | --- |
| Nama Use Case | Buat Tiket via Telegram |
| Aktor | Client, Super Client |
| Tujuan | Mencatat tiket baru melalui bot Telegram tanpa membuka aplikasi web |
| Prasyarat | Pengguna sudah menghubungkan akun aplikasi dengan akun Telegram menggunakan perintah `/link` |
| Alur Utama | Pengguna mengirim `/newticket`, bot menampilkan pilihan proyek, modul, dan jenis issue secara bertahap melalui inline button, dilanjutkan dengan input subjek dan deskripsi secara teks. Pengguna dapat mengetik `/cancel` untuk membatalkan proses di tahap manapun |
| Alur Alternatif | Jika akun belum terhubung, bot meminta pengguna melakukan `/link email@akun.com` terlebih dahulu. Untuk memutus koneksi, pengguna mengetik `/unlink` |
| Hasil Akhir | Tiket baru tersimpan di sistem dengan nomor tiket otomatis, dan bot mengirimkan konfirmasi kepada pengguna |

**Tabel 4.7 Use Case Narrative: Kelola Tiket via Notifikasi Telegram**

| Elemen | Use Case 7 |
| --- | --- |
| Nama Use Case | Kelola Tiket via Notifikasi Telegram |
| Aktor | Client, Super Client |
| Tujuan | Memungkinkan client merespons tiket yang telah selesai langsung dari notifikasi Telegram tanpa membuka aplikasi web |
| Prasyarat | Pengguna sudah menghubungkan akun Telegram dan tiket sudah berstatus `Done IT` |
| Alur Utama | Setelah tiket berstatus Done IT pada aplikasi web, bot mengirim notifikasi ke client dengan tombol Tutup Tiket atau Re-handle. Jika client memilih Tutup, status menjadi Closed dan client dapat mengirim rating 1–5. Jika client memilih Re-handle, status menjadi Re-handle dan tiket kembali ke alur penanganan |
| Alur Alternatif | Jika tiket sudah berubah status sebelum tombol diklik, bot menampilkan pesan bahwa tiket sudah diproses |
| Hasil Akhir | Semua tindakan client melalui bot, yaitu penutupan, re-handle, dan rating, tersimpan pada histori tiket sehingga audit trail tetap lengkap |

#### 4.3.1.3 Proses Bisnis Usulan

Proses bisnis usulan menempatkan sistem sebagai pusat pencatatan layanan. Client membuat tiket melalui aplikasi, sistem memberi nomor tiket, engineer memperbarui progres melalui perubahan status, client memantau progres secara langsung, dan manager memperoleh laporan untuk pengendalian layanan.

![Activity Diagram Proses Bisnis Usulan](Diagram/bab4-activity-proses-usulan.mmd)

**Gambar 4.5 Activity Diagram Proses Bisnis Usulan**

### 4.3.2 Model Data

#### 4.3.2.1 Pemodelan Data Konseptual

Model data konseptual sistem divisualisasikan sebagai berikut.

![Class Diagram](Diagram/bab4-class-diagram.mmd)

**Gambar 4.6 Class Diagram**

#### 4.3.2.2 Spesifikasi Basis Data

Tabel utama yang digunakan adalah `clients`, `users`, `projects`, `modules`, `issue_types`, `tickets`, `histories`, `images`, `flows`, `mandays`, dan `invoices`. Status tiket direpresentasikan melalui `flow_id` yang merujuk ke tabel `flows`, dengan state utama `Open`, `On Handle`, `Done IT`, `Closed`, dan `Re-handle`. Tabel-tabel tersebut mendukung pengelolaan data master, transaksi tiket, histori aktivitas, pengendalian alur kerja, evaluasi SLA, dan pengelolaan tagihan mandays secara terintegrasi.

#### 4.3.2.3 Estimasi Kebutuhan Simpanan Data

Dengan asumsi 1.000 tiket per tahun, rata-rata 3 histori per tiket, dan 1 sampai 2 lampiran per tiket, maka kebutuhan penyimpanan akan bertambah terutama pada direktori file unggahan. Oleh karena itu, strategi backup dan manajemen file harus diperhatikan pada implementasi produksi.

### 4.3.3 Struktur Menu/Tampilan

Struktur menu utama sistem dapat digambarkan sebagai berikut.

![Struktur Menu Sistem](Diagram/bab4-struktur-menu.mmd)

**Gambar 4.7 Struktur Menu Sistem**

### 4.3.4 User Interface dan User Experience Design

Perancangan antarmuka pada sistem ini menekankan kemudahan navigasi, kejelasan status tiket, dan pemisahan informasi berdasarkan peran pengguna. Pendekatan UI/UX dirancang agar client dapat melaporkan masalah dengan cepat, engineer dapat fokus pada antrean kerja, dan manager memperoleh informasi evaluatif tanpa harus menelusuri data mentah terlebih dahulu.

Prinsip perancangannya meliputi:

1. Konsistensi navigasi melalui sidebar dan subheader agar perpindahan antarhalaman tetap sederhana.
2. Penggunaan card, badge status, dan tabel terfilter untuk mempercepat pembacaan kondisi tiket.
3. Pemisahan tampilan berdasarkan peran sehingga pengguna hanya melihat menu dan informasi yang relevan dengan pekerjaannya.
4. Penyediaan aksi utama secara langsung pada halaman detail tiket agar proses update tidak tersebar ke banyak layar.
5. Dukungan interaksi mobile ringan melalui Telegram Bot untuk skenario tertentu pada sisi client.

Rancangan antarmuka utama pada sistem adalah:

1. Halaman login untuk autentikasi pengguna.
2. Dashboard untuk menampilkan ringkasan sesuai peran.
3. Halaman daftar tiket untuk monitoring operasional.
4. Halaman form tiket untuk pencatatan keluhan atau permintaan.
5. Halaman detail tiket untuk histori, lampiran, dan update status.
6. Halaman laporan tiket untuk rekap periodik.
7. Halaman laporan kepuasan pelanggan untuk evaluasi rating per klien dan per periode.
8. Halaman invoice mandays untuk menghitung dan menyimpan snapshot tagihan overused support.
9. Halaman laporan SLA breach untuk memantau tiket yang melewati target SLA.
10. Halaman retention dashboard untuk memantau client berisiko churn dan kontrak yang segera berakhir.

### 4.3.5 Strategi SEO

Karena sistem yang dibangun merupakan aplikasi support B2B yang berhubungan dengan loyalitas pelanggan, strategi SEO difokuskan pada penguatan kehadiran digital perusahaan dan kemudahan penemuan informasi layanan, bukan pada transaksi publik seperti e-commerce.

Strategi SEO yang diusulkan adalah:

1. Mengoptimalkan halaman website perusahaan yang menjelaskan layanan support, maintenance, dan implementasi produk CorSys dengan kata kunci terkait core banking support dan ticket support perbankan.
2. Menyusun struktur judul halaman, meta description, dan heading yang konsisten pada website korporat agar layanan support mudah dikenali mesin pencari.
3. Menyediakan konten edukatif seperti artikel troubleshooting, FAQ, atau studi kasus layanan untuk memperkuat otoritas domain perusahaan.
4. Menghubungkan halaman informasi layanan dengan panduan penggunaan Telegram Bot dan portal support agar jalur masuk pengguna lebih jelas.
5. Memastikan performa teknis website perusahaan tetap baik pada perangkat desktop maupun mobile untuk mendukung pengalaman pengguna dan peringkat pencarian.

### 4.3.6 Strategi Marketing

Strategi marketing pada penelitian ini diarahkan untuk mendukung retensi dan kepercayaan klien, bukan akuisisi massal pengguna umum. Fokusnya adalah menjaga kualitas hubungan layanan setelah implementasi sistem.

Strategi marketing yang diusulkan adalah:

1. Menjadikan dashboard kepuasan pelanggan dan retention dashboard sebagai alat evaluasi berkala untuk account management.
2. Menawarkan transparansi layanan support sebagai nilai tambah dalam proses perpanjangan maintenance contract.
3. Menggunakan data histori tiket dan rating sebagai bahan presentasi kualitas layanan kepada klien saat review bulanan atau kuartalan.
4. Menyampaikan kemudahan akses layanan melalui web dan Telegram Bot sebagai bagian dari komunikasi layanan purnajual.
5. Menindaklanjuti klien yang masuk kategori `watch list` atau `at risk` dengan pendekatan personal, review layanan, dan rencana perbaikan bersama.

### 4.3.7 Rancangan Masukan

Rancangan masukan utama pada sistem adalah:

1. Nama Masukan : Form Login
   Sumber       : Pengguna sistem (semua peran)
   Fungsi       : Autentikasi pengguna dan pembukaan sesi kerja
   Media        : Form web
   Rangkap      : 1 (tidak dicetak, diproses langsung oleh sistem)
   Frekuensi    : Setiap kali pengguna memulai sesi
   Volume       : Rata-rata 20–40 input per hari
   Format       : Lihat Lampiran D.1
   Keterangan   : Jika kredensial salah, sistem menampilkan pesan gagal login

2. Nama Masukan : Form Pembuatan Tiket
   Sumber       : Client, super client, atau admin
   Fungsi       : Mencatat keluhan, permintaan perubahan, atau konsultasi ke dalam nomor tiket resmi
   Media        : Form web dengan lampiran file opsional
   Rangkap      : 1 (tersimpan di database, tidak dicetak)
   Frekuensi    : Sesuai kebutuhan pelaporan klien
   Volume       : Rata-rata 5–15 tiket per hari
   Format       : Lihat Lampiran D.2
   Keterangan   : Nomor tiket dihasilkan otomatis oleh sistem; lampiran bersifat opsional

3. Nama Masukan : Form Update Tiket
   Sumber       : Engineer, manager, atau admin sesuai hak akses
   Fungsi       : Memperbarui status tiket, catatan penanganan, penugasan, dan mengunggah bukti penyelesaian
   Media        : Form web
   Rangkap      : 1 (tersimpan di database)
   Frekuensi    : Setiap kali terjadi perubahan status atau penambahan catatan pada tiket
   Volume       : Rata-rata 10–30 update per hari
   Format       : Lihat Lampiran D.3
   Keterangan   : Setiap perubahan dicatat otomatis pada histori tiket

4. Nama Masukan : Form Master Data
   Sumber       : Admin
   Fungsi       : Mengelola data referensi sistem meliputi client, project, module, user, dan issue type
   Media        : Form web
   Rangkap      : 1 (tersimpan di database)
   Frekuensi    : Tidak rutin; dilakukan saat penambahan atau perubahan data master
   Volume       : Rata-rata 1–5 input per minggu
   Format       : Lihat Lampiran D.4
   Keterangan   : Hanya dapat diakses oleh pengguna dengan peran admin

### 4.3.8 Rancangan Keluaran

Rancangan keluaran utama pada sistem adalah:

1. Nama Keluaran : Dashboard Operasional
   Fungsi        : Menampilkan ringkasan status tiket, performa engineer, dan metrik layanan sesuai peran pengguna yang sedang login
   Media         : Softcopy melalui web (halaman dashboard)
   Distribusi    : Admin, manager, engineer, super client, client
   Rangkap       : 1 (ditampilkan langsung di layar, tidak dicetak)
   Frekuensi     : Realtime; diperbarui setiap kali halaman dibuka atau data berubah
   Volume        : Rata-rata 30–60 akses per hari
   Format        : Lihat Lampiran C.1
   Keterangan    : Isi dashboard berbeda per peran; manager melihat ringkasan semua tiket dan widget kepuasan, engineer melihat tiket yang ditugaskan, client melihat tiket miliknya sendiri

2. Nama Keluaran : Laporan Tiket
   Fungsi        : Menyediakan rekap tiket berdasarkan filter periode, status, klien, proyek, dan penanggung jawab untuk keperluan evaluasi operasional
   Media         : Softcopy melalui web (halaman laporan)
   Distribusi    : Manager, admin, super client
   Rangkap       : 1 (ditampilkan di layar; dapat dicetak atau diekspor sesuai kebutuhan)
   Frekuensi     : Sesuai kebutuhan; umumnya dilihat mingguan atau bulanan
   Volume        : Rata-rata 10–20 akses per bulan
   Format        : Lihat Lampiran C.2
   Keterangan    : Filter tersedia untuk periode waktu, status tiket, nama klien, proyek, dan engineer penanggung jawab

3. Nama Keluaran : Laporan Kepuasan Pelanggan
   Fungsi        : Menyajikan rata-rata rating kepuasan per klien beserta distribusi nilai rating (1–5) dan indikator status kepuasan sebagai instrumen keputusan retensi klien
   Media         : Softcopy melalui web (halaman kepuasan pelanggan)
   Distribusi    : Manager, admin, super client
   Rangkap       : 1 (ditampilkan di layar dan dapat diekspor)
   Frekuensi     : Sesuai kebutuhan manajerial; umumnya dievaluasi bulanan
   Volume        : Rata-rata 5–10 akses per bulan
   Format        : Lihat Lampiran C.3
   Keterangan    : Indikator warna: hijau = Puas (rata-rata ≥ 4), kuning = Cukup (rata-rata ≥ 3), merah = Perlu Perhatian (rata-rata < 3); filter tersedia untuk periode dan klien

4. Nama Keluaran : Invoice Mandays
   Fungsi        : Menyajikan kandidat tagihan overused support, menyimpan snapshot invoice, serta menyediakan dokumen invoice dalam format PDF
   Media         : Softcopy melalui web dan PDF
   Distribusi    : Manager, admin, pihak yang memiliki hak akses invoice
   Rangkap       : 1 (ditampilkan di layar; dokumen invoice dapat diunduh)
   Frekuensi     : Sesuai kebutuhan penagihan
   Volume        : Bergantung pada jumlah kontrak dan overused support
   Format        : Lihat Lampiran C.4
   Keterangan    : Perhitungan total tagihan didasarkan pada sisa overused days yang belum pernah di-invoice

5. Nama Keluaran : Laporan SLA Breach
   Fungsi        : Menampilkan daftar tiket yang melewati target SLA berdasarkan periode, client, project, dan status
   Media         : Softcopy melalui web
   Distribusi    : Manager, admin, pihak yang memiliki hak akses SLA
   Rangkap       : 1 (ditampilkan di layar dan dapat dicetak)
   Frekuensi     : Sesuai kebutuhan monitoring layanan
   Volume        : Bergantung pada jumlah tiket yang melampaui SLA
   Format        : Lihat Lampiran C.5
   Keterangan    : Menampilkan target SLA, deadline, status tiket, dan jumlah hari keterlambatan

6. Nama Keluaran : Retention Dashboard
   Fungsi        : Menampilkan client berisiko churn, watch list, kontrak mandays yang segera berakhir, dan rata-rata rating bulan berjalan
   Media         : Softcopy melalui web
   Distribusi    : Manager dan admin
   Rangkap       : 1 (ditampilkan langsung di layar)
   Frekuensi     : Realtime; diperbarui setiap kali halaman dibuka
   Volume        : Sesuai kebutuhan evaluasi retensi
   Format        : Lihat Lampiran C.6
   Keterangan    : Health score digunakan untuk mengelompokkan client berisiko dan yang perlu perhatian

### 4.3.9 Sequence Diagram

Sequence diagram login ditunjukkan sebagai berikut.

![Sequence Diagram Login](Diagram/bab4-sequence-login.mmd)

**Gambar 4.8 Sequence Diagram Login**

Sequence diagram pembuatan tiket ditunjukkan sebagai berikut.

![Sequence Diagram Buat Tiket](Diagram/bab4-sequence-buat-tiket.mmd)

**Gambar 4.9 Sequence Diagram Pembuatan Tiket**

Sequence diagram update tiket ditunjukkan sebagai berikut.

![Sequence Diagram Update Tiket](Diagram/bab4-sequence-update-tiket.mmd)

**Gambar 4.10 Sequence Diagram Update Tiket**
