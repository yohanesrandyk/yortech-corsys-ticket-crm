# BAB V PENUTUP

## 5.1 Kesimpulan

Berdasarkan hasil analisis, perancangan, implementasi, dan pengujian, dapat disimpulkan bahwa:

1. Permasalahan utama pada proses layanan support terletak pada pencatatan keluhan yang belum terpusat, alur penanganan yang belum baku, histori yang belum terdokumentasi dengan baik, dan keterbatasan informasi bagi manajemen maupun pelanggan.
2. Aplikasi `CorSys Ticket Support CRM` berhasil dirancang sebagai sistem informasi berbasis web yang mendukung proses layanan pelanggan secara lebih terintegrasi melalui fitur login, dashboard, pembuatan tiket, pengelolaan status, histori, lampiran, laporan tiket, laporan kepuasan pelanggan, invoice mandays, laporan SLA breach, retention dashboard, dan integrasi Telegram Bot yang mencakup pembuatan tiket, pengecekan status tiket terakhir, penutupan oleh client, re-handle, dan pemberian rating.
3. Konsep CRM pada tahap `retain` diterapkan secara konkret melalui transparansi progres layanan, histori interaksi, evaluasi hasil penyelesaian berbasis rating, laporan kepuasan pelanggan per klien, dan widget kepuasan pada dashboard manajerial. Pendekatan ini membantu PT Intisoft Mitra Sejahtera mengidentifikasi klien dengan tingkat kepuasan rendah dan mengambil tindakan retensi secara proaktif.
4. Sistem menerapkan pengendalian akses berbasis peran sehingga fitur yang diakses oleh `admin`, `manager`, `engineer`, `super client`, dan `client` dapat dibedakan sesuai kebutuhan kerja masing-masing. Peran super client memberikan visibilitas tiket seluruh perusahaan kepada kontak utama klien tanpa memerlukan hak akses admin.
5. Model data yang menghubungkan klien, pengguna, proyek, modul, jenis issue, tiket, histori, lampiran, flow status, mandays, dan invoice menunjukkan bahwa sistem memiliki kompleksitas yang memadai untuk mendukung kebutuhan operasional dan layak dijadikan objek penelitian tugas akhir.
6. Hasil pengujian fungsional menunjukkan bahwa fitur utama sistem berjalan sesuai skenario, sehingga aplikasi dapat digunakan sebagai dasar implementasi layanan support yang lebih efektif dan terukur.

## 5.2 Saran

Saran yang dapat diberikan untuk pengembangan sistem berikutnya adalah:

1. Menambahkan fitur notifikasi otomatis melalui email atau WhatsApp agar pengguna memperoleh pembaruan status tiket secara real time.
2. Menambahkan modul knowledge base atau FAQ agar pelanggan dapat menemukan solusi mandiri untuk masalah yang berulang.
3. Menambahkan visualisasi analitik yang lebih mendalam, seperti waktu rata-rata penyelesaian, tren jenis masalah per periode, dan pengembangan lanjutan dari laporan SLA yang sudah tersedia.
4. Mengembangkan integrasi dengan sistem project management atau customer portal lain agar data layanan menjadi lebih terpadu.
5. Menambahkan mekanisme notifikasi otomatis kepada manager atau tim support apabila rata-rata kepuasan pelanggan suatu klien turun di bawah ambang batas tertentu (misalnya rata-rata rating < 3 dalam satu bulan), sehingga tindakan preventif dapat dilakukan sebelum klien memutuskan hubungan kerja.
6. Melakukan pengujian lanjutan pada aspek keamanan, performa, dan penerimaan pengguna untuk meningkatkan kualitas implementasi di lingkungan produksi.
