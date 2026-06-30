# BAB II STUDI PUSTAKA

## 2.1 Teori Umum

### 2.1.1 Sistem Informasi

Laudon dan Laudon (2020) mendefinisikan sistem informasi secara teknis sebagai sekumpulan komponen yang saling terhubung untuk mengumpulkan, memproses, menyimpan, dan mendistribusikan informasi guna mendukung pengambilan keputusan, koordinasi, dan pengendalian dalam suatu organisasi. Lebih lanjut, sistem informasi juga membantu manajer dan pekerja dalam menganalisis permasalahan, memvisualisasikan subjek yang kompleks, serta menciptakan produk baru. Sistem informasi mencakup tiga aktivitas utama, yaitu masukan (*input*), pemrosesan (*processing*), dan keluaran (*output*) yang menghasilkan informasi yang dibutuhkan organisasi (Laudon & Laudon, 2020).

Dalam konteks layanan dukungan teknis, sistem informasi berperan sebagai sarana untuk memastikan setiap keluhan pelanggan tercatat, ditangani, dan dapat dipantau statusnya secara terstruktur.

### 2.1.2 Analisis dan Perancangan Sistem

Kendall dan Kendall (2019) mendefinisikan analisis sistem sebagai kegiatan yang mempelajari masalah yang ada dan kebutuhan pengguna sehingga dapat mengusulkan perbaikan serta menentukan spesifikasi kebutuhan sistem baru yang akan dikembangkan. Perancangan sistem menurut Kendall dan Kendall (2019) merupakan tahapan mengubah kebutuhan yang telah diidentifikasi menjadi spesifikasi detail yang menjadi panduan bagi pengembang dalam membangun sistem, mencakup perancangan proses, data, antarmuka, dan aturan bisnis.

Pada penelitian ini, analisis dan perancangan dilakukan untuk membangun sistem ticket support yang sesuai dengan kebutuhan pelanggan, engineer, dan manajemen PT Intisoft Mitra Sejahtera, diwujudkan melalui model proses, model data, aturan bisnis, dan rancangan antarmuka.

### 2.1.3 Basis Data

Silberschatz, Korth, dan Sudarshan (2019) mendefinisikan sistem manajemen basis data (DBMS) sebagai kumpulan data yang saling berkaitan beserta seperangkat program untuk mengakses data tersebut. Kumpulan data ini, yang biasa disebut basis data, memuat informasi yang relevan bagi suatu organisasi. Tujuan utama DBMS adalah menyediakan cara yang mudah dan efisien untuk menyimpan serta mengambil informasi.

Penggunaan basis data relasional pada sistem ticket support diperlukan untuk menjaga konsistensi data pengguna, proyek, modul, tiket, histori, lampiran, dan laporan. Relasi antar tabel juga memudahkan penelusuran proses layanan dari awal hingga akhir.

### 2.1.4 Aplikasi Berbasis Web

Pressman dan Maxim (2019) mendefinisikan aplikasi berbasis web (*WebApps*) sebagai aplikasi perangkat lunak yang menggunakan internet atau intranet sebagai sarana pengiriman dan menggabungkan kemampuan komputasi, isi informasi, serta komunikasi dalam satu antarmuka yang dapat diakses melalui peramban web dari berbagai perangkat. WebApps bersifat *network-intensive*, terus berkembang dinamis, dan harus tersedia tanpa gangguan bagi pengguna dari berbagai lokasi.

Keunggulan pendekatan web adalah kemudahan akses lintas perangkat, pemeliharaan terpusat, dan kemudahan distribusi pembaruan. Untuk layanan support, aplikasi web memungkinkan pelanggan, engineer, dan manajemen mengakses informasi yang sama secara cepat sesuai hak akses masing-masing.

## 2.2 Teori Khusus

### 2.2.1 Customer Relationship Management

Buttle dan Maklan (2019) mendefinisikan CRM sebagai strategi bisnis inti yang mengintegrasikan proses dan fungsi internal dengan jaringan eksternal untuk menciptakan dan menyampaikan nilai kepada pelanggan sasaran secara menguntungkan. CRM didasarkan pada data pelanggan yang berkualitas tinggi dan dimungkinkan oleh teknologi informasi. Lebih lanjut, Buttle dan Maklan (2019) membagi siklus pengelolaan pelanggan menjadi tiga tahap utama, yaitu *acquire* (mendapatkan pelanggan baru), *enhance* (meningkatkan nilai dan kepuasan pelanggan yang ada), dan *retain* (mempertahankan pelanggan agar tidak berpindah ke kompetitor).

Dalam penelitian ini, fokus CRM berada pada tahap retain, yaitu mempertahankan klien institusi keuangan melalui layanan support yang responsif, transparan, dan terdokumentasi. Implementasi CRM pada sistem ini diwujudkan melalui penyimpanan data pelanggan, pengelolaan histori interaksi layanan, transparansi status tiket, pengukuran kepuasan melalui rating tiket, dan penyediaan laporan kepuasan pelanggan yang mendukung keputusan retensi klien.

### 2.2.2 Helpdesk dan Ticketing System

Tarigan, Kusosi, dan Usri (2022) mendeskripsikan helpdesk sebagai fungsi layanan terorganisasi yang bertugas menerima, mencatat, dan menindaklanjuti pertanyaan, keluhan, atau gangguan teknis dari pengguna secara terstruktur. Siahaan dan Kelvin (2023) memperjelas bahwa ticketing system merupakan mekanisme pencatatan setiap permintaan layanan ke dalam nomor tiket unik agar setiap kasus dapat ditelusuri berdasarkan status, prioritas, penanggung jawab, dan histori penyelesaiannya.

Sistem ticketing yang baik harus mendukung pencatatan yang konsisten, klasifikasi masalah, penugasan personel, eskalasi, monitoring, dan pelaporan.

### 2.2.3 Alur Status dan Penugasan Tiket

Alur status tiket menentukan tahapan penanganan sejak tiket dibuat hingga ditutup oleh pelanggan. Pada sistem ini, status tiket dibagi menjadi Open, On Handle, Done IT, Closed, dan Re-handle. Setelah client membuat tiket dengan status Open, manager menugaskan tiket kepada engineer untuk ditangani sehingga statusnya menjadi On Handle. Setelah engineer selesai, status diubah menjadi Done IT, kemudian client dapat menutup tiket (Closed) disertai penilaian rating, atau mengembalikan tiket untuk ditangani ulang (Re-handle). Alur ini memastikan setiap perubahan status terdokumentasi pada histori dan dapat dipantau secara transparan oleh seluruh pihak yang berwenang.

### 2.2.4 Role Based Access Control

Sandhu, Coyne, Feinstein, dan Youman (1996) memperkenalkan RBAC sebagai model pengendalian akses yang mengatur hak penggunaan sistem berdasarkan peran (*role*), di mana pengguna diberikan satu atau lebih peran dan setiap peran memiliki sekumpulan izin untuk mengakses sumber daya sistem. Model ini kemudian ditetapkan sebagai standar oleh *National Institute of Standards and Technology* (NIST) melalui publikasi NIST SP 800-162 sebagai kerangka acuan implementasi RBAC pada organisasi.

Aplikasi ini menerapkan lima peran utama, yaitu admin, manager, engineer, super client, dan client. Peran super client merupakan peran khusus pada sisi pelanggan yang diberikan kepada kontak utama perusahaan klien; berbeda dengan peran client biasa yang hanya dapat melihat tiket yang ia buat sendiri, super client dapat melihat seluruh tiket yang berkaitan dengan perusahaannya dan membuat tiket baru atas nama perusahaan tersebut. Setiap peran memiliki hak akses berbeda terhadap fitur dashboard, pembuatan tiket, pembaruan tiket, persetujuan tiket, penghapusan tiket, laporan, dan invoice. Pendekatan ini penting untuk menjaga keamanan data dan mencegah penyalahgunaan fungsi sistem.

### 2.2.5 Unified Modeling Language

*Object Management Group* (OMG, 2017) mendefinisikan Unified Modeling Language (UML) sebagai bahasa pemodelan tujuan umum dalam bidang rekayasa perangkat lunak yang menyediakan cara standar untuk memvisualisasikan perancangan suatu sistem. UML menyediakan berbagai jenis diagram yang mencakup aspek struktural (*class diagram*) maupun aspek perilaku (*use case diagram*, *sequence diagram*, *activity diagram*) yang dapat digunakan pada seluruh fase pengembangan sistem.

Dalam penelitian ini, diagram UML yang digunakan meliputi use case diagram, activity diagram, class diagram, dan sequence diagram untuk menggambarkan aktor, kebutuhan fungsional, relasi data, alur proses bisnis, dan interaksi antar komponen sistem.

#### 2.2.5.1 Use Case Diagram

Use case diagram menggambarkan interaksi antara aktor (pengguna atau sistem eksternal) dengan fungsi-fungsi yang disediakan oleh sistem. Diagram ini digunakan untuk mendefinisikan ruang lingkup sistem dan kebutuhan fungsional dari sudut pandang pengguna.

**Tabel 2.1 Simbol Use Case Diagram**

| No | Simbol | Nama | Keterangan |
|---|---|---|---|
| 1 | Gambar orang (*stick figure*) | Aktor | Pengguna atau sistem eksternal yang berinteraksi dengan sistem |
| 2 | Elips/oval | Use Case | Fungsi atau layanan yang disediakan sistem kepada aktor |
| 3 | Garis lurus | Asosiasi | Hubungan antara aktor dengan use case yang berinteraksi langsung |
| 4 | Garis putus-putus dengan label «include» | Include | Use case yang selalu dipanggil oleh use case lain sebagai bagian wajib |
| 5 | Garis putus-putus dengan label «extend» | Extend | Use case yang dipanggil hanya pada kondisi tertentu |
| 6 | Persegi panjang | Batas Sistem | Menentukan ruang lingkup sistem yang dirancang |

#### 2.2.5.2 Activity Diagram

Activity diagram menggambarkan alur kerja atau proses bisnis suatu sistem secara berurutan, mencakup keputusan, percabangan, dan proses paralel. Diagram ini digunakan untuk memvisualisasikan proses berjalan dan proses usulan dalam penelitian ini.

**Tabel 2.2 Simbol Activity Diagram**

| No | Simbol | Nama | Keterangan |
|---|---|---|---|
| 1 | Lingkaran hitam penuh | *Initial Node* | Titik awal alur aktivitas |
| 2 | Persegi panjang sudut membulat | *Action* | Aktivitas atau tindakan yang dilakukan dalam proses |
| 3 | Belah ketupat | *Decision* | Titik percabangan alur berdasarkan kondisi tertentu |
| 4 | Garis horizontal tebal | *Fork* | Pemisahan alur menjadi dua atau lebih proses paralel |
| 5 | Garis horizontal tebal | *Join* | Penggabungan dua atau lebih alur paralel menjadi satu |
| 6 | Lingkaran hitam di dalam lingkaran luar | *Activity Final Node* | Titik akhir alur aktivitas |
| 7 | Panah | *Control Flow* | Arah alur dari satu aktivitas ke aktivitas berikutnya |
| 8 | Persegi panjang dengan garis vertikal di tepi | *Swimlane* | Pembagian aktivitas berdasarkan peran atau entitas yang bertanggung jawab |

#### 2.2.5.3 Class Diagram

Class diagram menggambarkan struktur sistem dari sudut pandang kelas yang ada, mencakup atribut, metode, dan relasi antar kelas. Diagram ini digunakan untuk merancang struktur data dan keterhubungan entitas pada sistem ticket support.

**Tabel 2.3 Simbol Class Diagram**

| No | Simbol | Nama | Keterangan |
|---|---|---|---|
| 1 | Persegi panjang tiga bagian (nama, atribut, operasi) | Class | Representasi entitas dengan atribut dan operasinya |
| 2 | Garis dengan panah | Association | Hubungan antara dua kelas yang saling berinteraksi |
| 3 | Angka pada ujung garis relasi (1, 0..*, 1..*) | Multiplicity | Menunjukkan jumlah objek yang terlibat dalam suatu relasi |
| 4 | Tanda `+` sebelum nama | Public | Atribut atau metode yang dapat diakses oleh semua kelas lain |
| 5 | Tanda `-` sebelum nama | Private | Atribut atau metode yang hanya dapat diakses di dalam kelas itu sendiri |
| 6 | Tanda `#` sebelum nama | Protected | Atribut atau metode yang dapat diakses oleh kelas turunan |

#### 2.2.5.4 Sequence Diagram

Sequence diagram menggambarkan urutan interaksi antar objek dalam sistem untuk menyelesaikan suatu skenario use case tertentu berdasarkan urutan waktu. Diagram ini digunakan untuk menggambarkan alur login, pembuatan tiket, dan pembaruan status tiket.

**Tabel 2.4 Simbol Sequence Diagram**

| No | Simbol | Nama | Keterangan |
|---|---|---|---|
| 1 | Gambar orang (*stick figure*) | Aktor | Pengguna atau entitas eksternal yang memulai interaksi |
| 2 | Persegi panjang dengan nama di atas | Objek/*Lifeline* | Entitas atau komponen sistem yang terlibat dalam interaksi |
| 3 | Garis vertikal putus-putus | *Lifeline* | Representasi keberadaan suatu objek sepanjang waktu interaksi |
| 4 | Persegi panjang tipis pada *lifeline* | *Activation Bar* | Periode aktif sebuah objek saat sedang memproses suatu pesan |
| 5 | Panah dengan kepala penuh | *Message* | Pemanggilan metode atau pengiriman pesan dari satu objek ke objek lain |
| 6 | Panah putus-putus dengan kepala terbuka | *Return Message* | Pesan balikan yang dikirimkan setelah suatu proses selesai |

### 2.2.6 Pengujian Black Box

Pressman dan Maxim (2019) mendefinisikan pengujian *black box* (juga disebut *behavioral testing*) sebagai teknik pengujian yang berfokus pada persyaratan fungsional perangkat lunak. Teknik ini merancang kasus uji berdasarkan spesifikasi fungsi sistem tanpa memperhatikan struktur kode internal, sehingga memungkinkan penguji memvalidasi apakah setiap fungsi menghasilkan keluaran yang sesuai untuk kondisi masukan yang diberikan.

Pengujian dilakukan untuk memastikan fitur login, pembuatan tiket, pembaruan status, alur penanganan tiket, unggah lampiran, dashboard, laporan tiket, laporan kepuasan pelanggan, invoice mandays, laporan SLA breach, retention dashboard, dan pembuatan tiket via Telegram Bot berjalan sesuai kebutuhan pengguna.

### 2.2.7 Diagram Fishbone

Diagram fishbone atau diagram tulang ikan diperkenalkan oleh Kaoru Ishikawa sebagai alat analisis sebab-akibat (*cause-and-effect diagram*) untuk mengidentifikasi dan mengkategorikan akar penyebab suatu permasalahan secara sistematis. Dalam penelitian ini, diagram fishbone digunakan untuk menganalisis penyebab permasalahan pada proses layanan dukungan teknis yang berjalan di PT Intisoft Mitra Sejahtera.

**Tabel 2.5 Simbol Diagram Fishbone**

| No | Simbol | Nama | Keterangan |
|---|---|---|---|
| 1 | Panah horizontal mengarah ke kanan | *Backbone* (Tulang Punggung) | Garis utama yang menghubungkan seluruh penyebab menuju permasalahan utama |
| 2 | Kotak atau teks di ujung kanan panah | *Effect*/Masalah Utama | Permasalahan pokok yang sedang dianalisis penyebabnya |
| 3 | Garis diagonal pada *backbone* | *Bone* (Tulang Utama) | Kategori penyebab utama, seperti: metode, manusia, mesin, material |
| 4 | Garis yang menempel pada tulang utama | Sub-Penyebab | Faktor penyebab spesifik dari setiap kategori utama |

### 2.2.8 Flowchart

Flowchart adalah diagram yang menggambarkan urutan langkah-langkah suatu proses atau algoritma menggunakan simbol-simbol standar yang dihubungkan dengan anak panah. Dalam penelitian ini, flowchart digunakan untuk menggambarkan alir tahapan penelitian pada Bab III serta struktur menu aplikasi dan struktur organisasi perusahaan.

**Tabel 2.6 Simbol Flowchart**

| No | Simbol | Nama | Keterangan |
|---|---|---|---|
| 1 | Oval/persegi panjang sudut membulat | *Terminal* | Menandai titik awal (*Start*) atau titik akhir (*End*) dari suatu alur proses |
| 2 | Persegi panjang | Proses | Menggambarkan suatu langkah, operasi, atau tindakan yang dilakukan |
| 3 | Belah ketupat | Keputusan (*Decision*) | Titik percabangan alur berdasarkan kondisi Ya/Tidak atau True/False |
| 4 | Jajar genjang | Input/Output | Data yang dimasukkan ke sistem atau keluaran yang dihasilkan sistem |
| 5 | Panah | Alur (*Flow*) | Menunjukkan arah urutan proses dari satu langkah ke langkah berikutnya |

## 2.3 Tools yang Digunakan

### 2.3.1 Laravel

Muhajir dan Darmanto (2026) menyebutkan bahwa Laravel adalah *framework* PHP *open-source* berbasis pola MVC (*Model-View-Controller*) yang menyederhanakan pengembangan aplikasi web dengan menyediakan struktur pengkodean yang ekspresif. Laravel dilengkapi dengan fitur routing, validasi, ORM Eloquent, migration, seeder, artisan CLI, dan manajemen autentikasi yang mempercepat pembangunan aplikasi serta menjaga keterbacaan kode.

Pada penelitian ini, Laravel versi 10 digunakan sebagai fondasi seluruh logika aplikasi, pengelolaan basis data, dan sistem autentikasi.

### 2.3.2 MySQL

Silberschatz, Korth, dan Sudarshan (2019) menempatkan MySQL sebagai salah satu implementasi DBMS relasional yang paling banyak digunakan, yang menggunakan bahasa SQL (*Structured Query Language*) sebagai antarmuka standar untuk mendefinisikan, memanipulasi, dan mengontrol data. MySQL mendukung transaksi, integritas referensial melalui *foreign key*, dan pengindeksan yang mempercepat pengambilan data.

MySQL dipilih pada penelitian ini karena stabil, kompatibel dengan Laravel, dan mendukung integritas data melalui relasi *foreign key* antarentitas seperti client, project, module, ticket, dan history.

### 2.3.3 Metronic UI Template

Metronic adalah template antarmuka pengguna berbasis Bootstrap yang menyediakan komponen siap pakai seperti card, tabel, badge, modal, dan navigasi responsif. Pada aplikasi ini, Metronic digunakan sebagai kerangka tampilan untuk semua halaman, mulai dari dashboard hingga laporan, sehingga konsistensi visual dapat terjaga tanpa perlu membangun komponen antarmuka dari awal.

### 2.3.4 Telegram Bot API

Telegram Bot API adalah antarmuka pemrograman yang memungkinkan pengembang membangun bot pada platform pesan Telegram untuk berinteraksi dengan pengguna secara otomatis. Bot dapat menerima pesan teks, inline button, dan callback dari pengguna tanpa memerlukan akun berbayar.

Pada penelitian ini, Telegram Bot API diintegrasikan sebagai kanal interaksi dua arah yang mencakup pembuatan tiket oleh client serta respons lanjutan setelah tiket dinyatakan selesai. Pengguna menghubungkan akun aplikasi dengan akun Telegram menggunakan perintah `/link email@akun.com`, dan dapat memutus koneksi menggunakan perintah `/unlink`. Satu akun Telegram hanya dapat dihubungkan ke satu akun sistem untuk menjaga keamanan data.

Dari sisi client, pengguna yang telah menghubungkan akun dapat membuat tiket baru melalui perintah `/newticket`, mengikuti alur percakapan untuk memilih proyek, modul, jenis issue, subjek, dan deskripsi masalah menggunakan inline button dan teks biasa, sehingga mempercepat pelaporan tanpa harus membuka aplikasi web.

Dari sisi client dan super client, bot menyediakan perintah `/start`, `/newticket`, `/status`, dan `/cancel` untuk memulai interaksi, membuat tiket baru melalui wizard, memeriksa tiket terakhir, atau membatalkan proses input. Proses pembuatan tiket dilakukan bertahap melalui pemilihan project, modul, dan jenis issue menggunakan inline button, kemudian dilanjutkan dengan input subjek dan deskripsi melalui teks.

Ketika tiket pada aplikasi web ditandai selesai (Done IT), bot mengirimkan notifikasi kepada client pembuat tiket yang memiliki akun Telegram terhubung, disertai tombol untuk menutup tiket (Closed) atau mengembalikannya untuk dikerjakan ulang (Re-handle). Setelah tiket ditutup, client dapat memberikan rating kepuasan 1–5 langsung melalui Telegram tanpa membuka aplikasi web.

Seluruh tindakan yang dilakukan melalui Telegram — pembuatan tiket, penutupan, pengembalian untuk re-handle, dan penilaian — tercatat pada histori tiket di sistem, sehingga audit trail tetap lengkap meskipun tindakan dilakukan di luar antarmuka web.

### 2.3.5 Visual Studio Code dan Git

Visual Studio Code digunakan sebagai code editor karena mendukung pengembangan PHP, Blade, dan JavaScript secara efisien dengan fitur IntelliSense, debugging, dan ekstensi yang lengkap. Git digunakan untuk mengelola versi pengembangan agar perubahan kode dapat ditelusuri dan dikembalikan jika diperlukan.

## 2.4 Penelitian Terdahulu

Penelitian terdahulu diperlukan untuk menunjukkan posisi penelitian, kesenjangan riset, dan kontribusi yang ditawarkan. Topik yang relevan untuk penelitian ini meliputi CRM, helpdesk, ticketing system, kepuasan pelanggan, dan role based access control. Secara umum, penelitian-penelitian sebelumnya menunjukkan bahwa penerapan CRM berbasis web mampu meningkatkan kualitas interaksi dengan pelanggan, sedangkan implementasi ticketing system mampu mempercepat proses pencatatan dan penyelesaian masalah. Namun, masih terdapat kebutuhan akan sistem yang tidak hanya mencatat tiket, tetapi juga menyediakan laporan kepuasan pelanggan, dashboard kinerja per peran, pengelolaan manday, dan kontrol hak akses berlapis dalam satu aplikasi terintegrasi.

Ringkasan penelitian terdahulu yang relevan disajikan pada tabel berikut.

**Tabel 2.7 Penelitian Terdahulu**

| No | Peneliti dan Tahun | Judul | Metode | Hasil Utama |
| --- | --- | --- | --- | --- |
| 1 | Tarigan, R., Kusosi, I., & Usri, A. (2022) | Perancangan Aplikasi Helpdesk Ticketing System Pada PT. Indonesia Nippon Seiki | Waterfall, UML | Aplikasi helpdesk dengan pencatatan tiket, penugasan petugas, pembaruan status, dan pelaporan real time pada perusahaan manufaktur |
| 2 | Siahaan, M. & Kelvin. (2023) | Pengembangan Helpdesk Ticketing System berbasis Website dengan menggunakan metode SDLC, XP, dan Scrum | SDLC, XP, Scrum | Sistem helpdesk berbasis web dengan pendekatan agile yang mempercepat siklus pengembangan dan meningkatkan ketepatan waktu penyelesaian fitur |
| 3 | Muhajir, A. & Darmanto, E. (2026) | Pembangunan Sistem Helpdesk Ticketing Berbasis Web Menggunakan Framework Laravel | Waterfall, Laravel | Sistem helpdesk berbasis Laravel dengan manajemen tiket, notifikasi, dan laporan operasional yang meningkatkan efisiensi penanganan keluhan |
| 4 | Rezkika, W. R., Handayani, M., & Larasati, M. F. (2026) | Implementasi Sistem Customer Relationship Management (CRM) Berbasis Website untuk Pengelolaan Membership dan Loyalty Point pada CV. Honda Karya Utama Kisaran | Waterfall, UML, PHP, MySQL | Sistem CRM berbasis web yang mengintegrasikan pengelolaan keanggotaan dan poin loyalitas pelanggan untuk meningkatkan retensi pada segmen retail |
| 5 | Nasich, A. K., Wicaksono, S. A., & Saputra, M. C. (2025) | Implementasi Role Based Access Control (RBAC) dalam Sistem Informasi Manajemen Pelanggan dan Pembayaran Air Berbasis Web (Studi pada PT Tirta Wangi Sejahtera) | Scenario-Driven Role Engineering, RBAC | Model RBAC dengan katalog permission, constraint, hierarki role, dan task profile yang efektif untuk sistem informasi manajemen pelanggan multi-peran |

Perbedaan mendetail antara penelitian ini dengan masing-masing penelitian terdahulu di atas dibahas pada Bab III Sub-Bab 3.2.
