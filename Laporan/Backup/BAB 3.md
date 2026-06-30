# BAB III METODOLOGI PENELITIAN

## 3.1 Tahapan Penelitian

Penelitian ini dilakukan melalui tahapan yang terstruktur agar solusi yang dihasilkan dapat dipertanggungjawabkan secara akademik dan sesuai dengan kebutuhan pengguna di PT Intisoft Mitra Sejahtera. Setiap tahapan memiliki luaran yang menjadi masukan bagi tahapan berikutnya.

### Tahap 1: Identifikasi Masalah

Tahap pertama dilakukan dengan memahami kondisi layanan dukungan teknis yang berjalan. Identifikasi dilakukan melalui pengamatan terhadap media komunikasi yang digunakan, alur penanganan keluhan, mekanisme koordinasi antarpetugas, dan ketersediaan informasi bagi manajemen. Hasil identifikasi berupa daftar permasalahan yang menjadi dasar perumusan masalah penelitian.

### Tahap 2: Pengumpulan Data

Data dikumpulkan menggunakan empat metode, yaitu:

1. **Observasi.** Dilakukan terhadap proses penerimaan keluhan pelanggan, distribusi penugasan engineer, proses follow up, dan cara manajemen memantau penyelesaian masalah. Observasi bertujuan mengidentifikasi hambatan pada sistem berjalan secara langsung.
2. **Wawancara.** Dilakukan kepada pihak yang terlibat dalam proses layanan support, meliputi administrator, manager, engineer, super client, dan pengguna akhir. Wawancara difokuskan pada kebutuhan informasi, kendala operasional, dan harapan terhadap sistem yang diusulkan.
3. **Studi Dokumen.** Dilakukan dengan mempelajari format laporan keluhan, bukti komunikasi, data proyek, data modul aplikasi, dan dokumen kebutuhan maintenance. Studi dokumen membantu peneliti memahami entitas data yang harus tersedia dalam sistem.
4. **Studi Pustaka.** Dilakukan dengan mempelajari buku, jurnal, prosiding, dan dokumentasi framework yang relevan dengan topik CRM, helpdesk, ticketing system, basis data relasional, UML, dan pengujian sistem.

Luaran tahap ini berupa pemahaman menyeluruh terhadap proses bisnis berjalan, data entitas, dan referensi akademik yang mendukung perancangan sistem.

### Tahap 3: Analisis Kebutuhan Sistem

Data yang telah dikumpulkan dianalisis untuk menentukan kebutuhan sistem. Analisis meliputi:

1. Analisis proses bisnis berjalan menggunakan activity diagram dan fishbone diagram untuk mengidentifikasi akar masalah dari aspek manusia, metode, media, data, dan pengendalian.
2. Identifikasi kebutuhan fungsional, yaitu login, pembuatan tiket (termasuk melalui Telegram Bot), pembaruan status, unggah lampiran bukti, persetujuan atau penolakan tiket oleh client, dashboard per peran, laporan tiket, laporan kepuasan pelanggan, invoice mandays, laporan SLA breach, dan retention dashboard.
3. Identifikasi kebutuhan nonfungsional, yaitu kemudahan penggunaan, keamanan berbasis peran (RBAC), integritas data, dan akses melalui web.
4. Penentuan aktor sistem beserta hak aksesnya, meliputi admin, manager, engineer, super client, dan client.
5. Analisis data kepuasan pelanggan melalui agregasi nilai rating tiket untuk mendukung identifikasi klien yang membutuhkan perhatian khusus dalam konteks CRM retain.

Luaran tahap ini berupa dokumen spesifikasi kebutuhan fungsional dan nonfungsional, daftar aktor, business model canvas, aturan bisnis, serta diagram fishbone analisis masalah.

### Tahap 4: Perancangan Sistem

Perancangan sistem dilakukan menggunakan pendekatan terstruktur berbasis UML, business model analysis, dan model data relasional. Artefak yang dihasilkan meliputi:

1. Business Model Canvas yang menjelaskan proposisi nilai, segmen pelanggan, saluran layanan, hubungan pelanggan, sumber pendapatan, sumber daya utama, aktivitas utama, mitra utama, dan struktur biaya sistem yang diusulkan.
2. Aturan bisnis yang menjadi dasar pengendalian alur tiket, hak akses, dan evaluasi layanan.
3. Use case diagram yang menggambarkan interaksi antara lima aktor dengan enam belas use case utama pada sistem.
4. Use case narrative yang menjelaskan alur normal dan alternatif untuk setiap use case.
5. Class diagram konseptual (tanpa method) yang menggambarkan entitas dan relasi data antar tabel.
6. Spesifikasi basis data yang memuat struktur tabel, kunci utama, kunci tamu, tipe data, dan atribut penting.
7. Rancangan antarmuka untuk halaman login, dashboard, daftar tiket, detail tiket, laporan tiket, laporan kepuasan pelanggan, invoice mandays, laporan SLA breach, dan retention dashboard.
8. Struktur menu yang menggambarkan hierarki navigasi sistem per peran pengguna.
9. Strategi SEO dan strategi marketing untuk mendukung visibilitas layanan support digital perusahaan.

Luaran tahap ini berupa dokumen rancangan yang siap dijadikan acuan implementasi.

### Tahap 5: Implementasi Sistem

Rancangan yang telah disusun diimplementasikan menjadi aplikasi berbasis web menggunakan teknologi berikut:

1. Bahasa pemrograman PHP dengan framework Laravel sebagai fondasi aplikasi.
2. MySQL sebagai sistem manajemen basis data relasional.
3. Blade Template Engine untuk pengelolaan tampilan.
4. Metronic UI Template sebagai kerangka antarmuka pengguna.
5. XAMPP sebagai lingkungan pengembangan lokal.

Implementasi mengikuti pola Model-View-Controller (MVC) agar logika aplikasi, tampilan, dan pengolahan data terpisah dengan jelas. Pengendalian akses diimplementasikan menggunakan mekanisme Role Based Access Control (RBAC) yang membatasi fitur sesuai peran pengguna.

Luaran tahap ini berupa aplikasi `CorSys Ticket Support CRM` yang dapat dijalankan dan diuji.

### Tahap 6: Pengujian Sistem

Pengujian dilakukan menggunakan metode black box testing berdasarkan skenario penggunaan utama. Skenario yang diuji meliputi:

1. Validasi login sesuai kredensial dan peran pengguna.
2. Keberhasilan pembuatan tiket oleh client.
3. Keberhasilan alur status tiket: penugasan tiket oleh manager, pengerjaan oleh engineer hingga status Done IT, serta penutupan atau pengembalian tiket oleh client disertai rating.
4. Keberhasilan unggah lampiran dan penyimpanan histori tiket.
5. Keberhasilan pemunculan dashboard sesuai hak akses per peran.
6. Keberhasilan pemunculan laporan tiket.
7. Keberhasilan pemunculan laporan kepuasan pelanggan dengan filter periode dan klien, serta akurasi perhitungan rata-rata rating per klien.
8. Keberhasilan pembuatan tiket melalui Telegram Bot oleh pengguna yang telah menghubungkan akun aplikasi dengan akun Telegram menggunakan perintah `/link`, serta keberhasilan pemutusan koneksi menggunakan `/unlink`.
9. Keberhasilan alur respons client via Telegram: setelah tiket ditandai Done IT pada aplikasi web, bot mengirimkan notifikasi kepada client, dan client dapat menutup tiket beserta memberikan penilaian rating, atau mengembalikan tiket untuk re-handle melalui inline button tanpa membuka aplikasi web.
10. Keberhasilan penyajian keluaran manajerial tambahan, yaitu invoice mandays, laporan SLA breach, dan retention dashboard sesuai filter dan hak akses pengguna.

Hasil pengujian dinyatakan berhasil apabila keluaran sistem sesuai dengan skenario dan kebutuhan yang telah ditentukan.

### Tahap 7: Evaluasi dan Penyusunan Laporan

Hasil implementasi dan pengujian dievaluasi untuk memastikan kesesuaian antara sistem yang dibangun dengan kebutuhan yang telah diidentifikasi. Apabila ditemukan ketidaksesuaian, proses kembali ke tahap perancangan untuk dilakukan perbaikan. Seluruh proses penelitian kemudian didokumentasikan ke dalam laporan tugas akhir.

### Diagram Alir Tahapan Penelitian

Keterkaitan antar tahapan penelitian digambarkan pada diagram alir berikut.

![Diagram Alir Tahapan Penelitian](Diagram/bab3-alir-tahapan-penelitian.mmd)

**Gambar 3.1 Diagram Alir Tahapan Penelitian**

Diagram tersebut menunjukkan bahwa penelitian bersifat iteratif. Apabila hasil pengujian belum sesuai kebutuhan, proses kembali ke tahap perancangan untuk diperbaiki sebelum sistem dinyatakan layak.

---

## 3.2 Perbedaan dari Penelitian Sebelumnya

Penelitian ini membandingkan kontribusinya dengan lima penelitian terdahulu yang digunakan sebagai referensi pada Bab II. Perbedaan diuraikan sebagai berikut.

**1. Tarigan, R., Kusosi, I., & Usri, A. (2022) — Perancangan Aplikasi Helpdesk Ticketing System Pada PT. Indonesia Nippon Seiki, Jurnal Sisfokom 11(1), 9–18.**

Penelitian Tarigan et al. menghasilkan sistem helpdesk dengan fitur pencatatan tiket, penugasan petugas, pembaruan status, dan pelaporan real time. Perbedaan penelitian ini terletak pada penambahan laporan kepuasan pelanggan berbasis rating tiket sebagai instrumen CRM retain, dashboard per peran pengguna, histori interaksi berlapis, dan pengelolaan manday maintenance. Penelitian ini juga menyasar konteks perusahaan penyedia solusi teknologi perbankan dengan klien institusi keuangan, bukan manufaktur.

**2. Siahaan, M. & Kelvin. (2023) — Pengembangan Helpdesk Ticketing System berbasis Website dengan menggunakan metode SDLC, XP, dan Scrum, KLIK 4(3), 1399–1410.**

Penelitian Siahaan & Kelvin menggunakan pendekatan agile (XP dan Scrum) yang mempercepat siklus pengembangan. Perbedaan penelitian ini terletak pada penggunaan metode waterfall yang lebih sesuai untuk objek penelitian dengan kebutuhan yang sudah terdefinisi jelas, serta penambahan RBAC dengan lima peran pengguna yang berbeda, dashboard kinerja per peran, dan laporan kepuasan pelanggan sebagai komponen CRM yang tidak dibahas dalam penelitian tersebut.

**3. Muhajir, A. & Darmanto, E. (2026) — Pembangunan Sistem Helpdesk Ticketing Berbasis Web Menggunakan Framework Laravel, JURPIKAT 7(2), 1599–1615.**

Penelitian Muhajir & Darmanto membangun sistem helpdesk berbasis Laravel dengan fitur manajemen tiket, notifikasi, dan laporan operasional. Meskipun menggunakan framework yang sama, penelitian ini menambahkan sistem penilaian kepuasan pelanggan per tiket, laporan kepuasan pelanggan berbasis agregasi rating, dan kanal pembuatan tiket melalui Telegram Bot yang tidak tersedia pada sistem yang dikembangkan oleh Muhajir & Darmanto.

**4. Rezkika, W. R., Handayani, M., & Larasati, M. F. (2026) — Implementasi Sistem Customer Relationship Management (CRM) Berbasis Website untuk Pengelolaan Membership dan Loyalty Point pada CV. Honda Karya Utama Kisaran, JUSTIAN BSI 7(1), 50–58.**

Penelitian tersebut mengimplementasikan CRM berbasis web untuk pengelolaan keanggotaan dan poin loyalitas pada segmen retail. Perbedaan mendasar penelitian ini terletak pada domain dan pendekatan CRM: penelitian ini berfokus pada CRM tahap retain dalam konteks layanan support IT kepada institusi keuangan, bukan pengelolaan membership konsumen akhir. Loyalitas diukur melalui rating kepuasan tiket, bukan poin transaksi pembelian.

**5. Nasich, A. K., Wicaksono, S. A., & Saputra, M. C. (2025) — Implementasi Role Based Access Control (RBAC) dalam Sistem Informasi Manajemen Pelanggan dan Pembayaran Air Berbasis Web (Studi pada PT Tirta Wangi Sejahtera), J-PTIIK Universitas Brawijaya 9(9).**

Penelitian tersebut menerapkan RBAC dengan pendekatan Scenario-Driven Role Engineering pada sistem manajemen pelanggan PDAM. Perbedaan penelitian ini terletak pada konteks penerapan RBAC yang lebih kompleks karena melibatkan lima peran dengan alur kerja tiket yang saling bergantung (admin, manager, engineer, super client, dan client), serta penambahan laporan kepuasan pelanggan sebagai instrumen keputusan retensi klien yang tidak dibahas dalam penelitian tersebut.

Secara keseluruhan, penelitian ini berkontribusi pada pengembangan sistem helpdesk yang tidak hanya menyelesaikan permasalahan operasional pencatatan tiket, tetapi juga mengintegrasikan pendekatan CRM retain melalui laporan kepuasan pelanggan, dashboard manajerial per peran, dan kanal pembuatan tiket melalui Telegram Bot dalam satu aplikasi terintegrasi untuk konteks perusahaan penyedia teknologi perbankan.
