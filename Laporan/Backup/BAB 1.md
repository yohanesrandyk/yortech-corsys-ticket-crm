# BAB I PENDAHULUAN

## 1.1 Latar Belakang

Transformasi digital mendorong perusahaan penyedia jasa teknologi informasi untuk memberikan layanan purnajual yang lebih cepat, terukur, dan terdokumentasi. PT Intisoft Mitra Sejahtera adalah salah satu perusahaan teknologi informasi di Indonesia yang bergerak di bidang solusi perbankan dan keuangan digital melalui produk unggulannya, CorSys Core Banking System. Perusahaan ini telah melayani lebih dari 51 klien aktif dari segmen institusi keuangan, termasuk BPR, BPRS, Bank Umum, Koperasi, dan Multifinance, dengan pengalaman lebih dari 22 tahun di industri. Setelah proses implementasi sistem selesai dilakukan, kebutuhan klien tidak berhenti pada tahap penggunaan awal, melainkan berlanjut pada layanan konsultasi, pelaporan kendala, permintaan perubahan sistem, dan monitoring penyelesaian pekerjaan secara berkelanjutan.

Kondisi tersebut menuntut adanya sistem yang mampu mengelola interaksi dengan klien secara terstruktur agar kualitas layanan tetap terjaga. Pada praktiknya, proses penanganan keluhan dan permintaan dukungan teknis masih sering dilakukan melalui percakapan personal, surat elektronik, dan pesan instan. Cara kerja tersebut menimbulkan beberapa masalah, seperti data keluhan tersebar pada banyak media, tidak adanya nomor tiket yang konsisten, status penanganan sulit dipantau, histori aktivitas tidak terdokumentasi dengan baik, dan manajemen kesulitan mengukur performa tim support serta tingkat kepuasan klien. Akibatnya, perusahaan berisiko mengalami keterlambatan respons, duplikasi pekerjaan, miskomunikasi dengan klien, serta menurunnya loyalitas klien yang berpotensi berpindah ke kompetitor.

Aplikasi `CorSys Ticket Support CRM` dikembangkan untuk menjawab kebutuhan tersebut melalui pendekatan sistem informasi berbasis web yang mendukung proses pencatatan tiket, penetapan prioritas, distribusi penanganan, pelacakan histori, unggah lampiran bukti, monitoring dashboard, pelaporan tiket, evaluasi penggunaan manday maintenance, dan laporan kepuasan pelanggan berbasis rating. Sistem ini tidak hanya berfungsi sebagai helpdesk operasional, tetapi juga sebagai sarana pengelolaan hubungan pelanggan pada tahap retensi karena perusahaan dapat menjaga komunikasi layanan, kecepatan respons, transparansi progres penyelesaian masalah, dan pemantauan tingkat kepuasan klien secara agregat.

Berdasarkan panduan tugas akhir peminatan Enterprise System/CRM, penelitian ini mengikuti skema CRM **Pilihan 2**, yaitu berfokus pada salah satu tahapan CRM, yakni `retain`, dengan seluruh fitur utama aplikasi berjalan. Penelitian ini juga menghasilkan lebih dari dua keluaran laporan untuk kebutuhan pengambilan keputusan dan memperlihatkan keterkaitan antara proses bisnis, model data, serta solusi aplikasi dalam meningkatkan loyalitas pelanggan. Oleh sebab itu, penelitian ini diarahkan pada perancangan dan pengembangan sistem informasi ticket support berbasis CRM yang dapat meningkatkan efektivitas layanan dukungan teknis, memperkuat kontrol internal, dan mendukung keputusan retensi klien melalui data kepuasan pelanggan.

## 1.2 Masalah

### 1.2.1 Identifikasi Masalah

Berdasarkan kondisi yang diamati pada proses layanan dukungan teknis, masalah yang dapat diidentifikasi adalah sebagai berikut.

1. Pencatatan keluhan pelanggan belum terpusat sehingga informasi sering tersebar di beberapa media komunikasi.
2. Pelanggan dan manajemen belum memperoleh visibilitas status penanganan tiket secara real time.
3. Penugasan engineer, proses pengecekan, dan proses persetujuan belum terdokumentasi dalam satu alur kerja yang jelas.
4. Riwayat perubahan status, catatan aktivitas, dan bukti penyelesaian belum tersimpan secara konsisten.
5. Pengendalian prioritas masalah dan target penyelesaian belum dilakukan secara sistematis.
6. Manajemen belum memiliki dashboard kinerja dan laporan periodik yang memadai untuk mengevaluasi kualitas layanan.
7. Penggunaan manday maintenance berpotensi tidak terkontrol apabila tidak didukung oleh data tiket yang akurat.
8. Belum tersedia laporan kepuasan pelanggan yang dapat digunakan manajemen untuk mengidentifikasi klien yang berisiko berpindah ke kompetitor akibat ketidakpuasan terhadap layanan support.

### 1.2.2 Perumusan Masalah

Perumusan masalah pada penelitian ini adalah sebagai berikut.

1. Bagaimana merancang sistem informasi ticket support berbasis web yang terintegrasi untuk mendukung proses layanan pelanggan?
2. Bagaimana menerapkan konsep CRM pada proses penanganan keluhan pelanggan agar hubungan perusahaan dengan pelanggan dapat dipertahankan?
3. Bagaimana membangun mekanisme pengelolaan tiket yang meliputi pembuatan tiket, penetapan prioritas, penanganan, pengecekan, persetujuan, dan pelaporan?
4. Bagaimana menyediakan dashboard dan laporan yang dapat digunakan oleh pelanggan, engineer, dan manajemen untuk pengambilan keputusan?

### 1.2.3 Batasan Masalah

Agar penelitian lebih terarah, batasan masalah yang digunakan adalah sebagai berikut.

1. Sistem yang dibahas adalah aplikasi `CorSys Ticket Support CRM` berbasis web.
2. Fokus CRM pada penelitian ini berada pada tahap `retain`, yaitu mempertahankan klien institusi keuangan melalui peningkatan kualitas layanan dukungan teknis dan penyediaan laporan kepuasan pelanggan berbasis penilaian tiket.
3. Aktor sistem dibatasi pada `admin`, `manager`, `engineer`, `super client`, dan `client`. Peran `super client` memiliki kemampuan melihat seluruh tiket yang berkaitan dengan perusahaannya dan membuat tiket baru, berbeda dengan `client` biasa yang hanya dapat melihat tiket miliknya sendiri.
4. Proses utama yang dibahas meliputi autentikasi pengguna, pengelolaan tiket, pengelolaan proyek dan modul, pelacakan histori, unggah lampiran, dashboard, laporan tiket, laporan kepuasan pelanggan, invoice mandays, laporan SLA breach, retention dashboard, serta pembuatan tiket dan respons client melalui Telegram Bot.
5. Penelitian tidak membahas integrasi pembayaran online, laporan keuangan terintegrasi, maupun pengembangan aplikasi mobile native.
6. Pengujian sistem dibatasi pada pengujian fungsional berbasis skenario penggunaan dan validasi kebutuhan pengguna.

## 1.3 Tujuan dan Manfaat Penelitian

### 1.3.1 Tujuan Penelitian

Tujuan penelitian ini adalah:

1. Merancang dan membangun sistem informasi ticket support berbasis web yang terintegrasi dengan proses layanan pelanggan PT Intisoft Mitra Sejahtera.
2. Menerapkan konsep CRM pada aktivitas dukungan teknis agar perusahaan dapat meningkatkan kepuasan dan loyalitas klien institusi keuangan.
3. Menyediakan mekanisme monitoring status tiket, histori penanganan, dan evaluasi kinerja tim support secara terukur.
4. Menghasilkan dashboard dan laporan manajerial yang dapat membantu pengambilan keputusan terkait kualitas layanan dan kepuasan pelanggan.
5. Menghasilkan laporan kepuasan pelanggan berbasis rating tiket sebagai instrumen CRM untuk mendukung keputusan retensi klien dan identifikasi klien yang membutuhkan perhatian khusus.

### 1.3.2 Manfaat Penelitian

Manfaat yang diharapkan dari penelitian ini adalah sebagai berikut.

1. Bagi perusahaan, sistem membantu standarisasi proses layanan support, mempercepat respons, dan memperkuat kontrol operasional.
2. Bagi pelanggan, sistem memberikan transparansi progres penanganan masalah dan mempermudah penyampaian keluhan atau permintaan perubahan.
3. Bagi manajemen, sistem menyediakan data historis, dashboard, dan laporan yang mendukung evaluasi performa layanan.
4. Bagi penulis, penelitian menjadi sarana penerapan ilmu analisis sistem, perancangan basis data, pengembangan aplikasi web, dan penerapan konsep CRM.
5. Bagi akademik, hasil penelitian dapat menjadi referensi untuk pengembangan topik enterprise system, CRM, dan helpdesk berbasis web.

## 1.4 Sistematika Penulisan

Sistematika penulisan tugas akhir ini disusun dalam lima bab. Bab pertama berisi pendahuluan yang menjelaskan latar belakang, identifikasi masalah, perumusan masalah, batasan masalah, tujuan penelitian, manfaat penelitian, dan gambaran umum susunan laporan.

Bab kedua berisi studi pustaka yang memaparkan teori-teori umum, teori khusus yang berkaitan dengan CRM, helpdesk, ticketing system, UML, basis data, pengujian, serta tools yang digunakan dalam pembangunan aplikasi.

Bab ketiga berisi metodologi penelitian yang menjelaskan tahapan penelitian, teknik pengumpulan data, teknik analisis, metode perancangan, metode implementasi, metode pengujian, serta perbedaan penelitian ini dengan penelitian sebelumnya.

Bab keempat berisi analisis dan pembahasan yang mencakup analisis proses sistem berjalan, analisis masalah, business model canvas, aturan bisnis, identifikasi kebutuhan, use case, model data, struktur menu, rancangan antarmuka, strategi SEO, strategi marketing, serta rancangan masukan dan keluaran sistem.

Bab kelima berisi penutup yang memuat kesimpulan berdasarkan hasil analisis, perancangan, implementasi, dan pengujian, serta saran untuk pengembangan sistem pada penelitian berikutnya.
