# ABSTRAK

**Rancang Bangun Sistem Informasi Ticket Support Berbasis CRM untuk Meningkatkan Retensi Pelanggan pada PT Intisoft Mitra Sejahtera**

PT Intisoft Mitra Sejahtera merupakan perusahaan teknologi informasi yang bergerak di bidang solusi perbankan dan keuangan digital dengan lebih dari 51 klien aktif dari segmen BPR, BPRS, Bank Umum, Koperasi, dan Multifinance. Pasca implementasi sistem, perusahaan menghadapi tantangan dalam mengelola layanan dukungan teknis secara terstruktur. Proses penanganan keluhan masih dilakukan melalui percakapan personal, surat elektronik, dan pesan instan sehingga data tersebar, histori tidak terdokumentasi, status penanganan sulit dipantau, dan manajemen tidak memiliki data agregat untuk mengukur kepuasan klien. Kondisi ini meningkatkan risiko penurunan loyalitas klien yang berpotensi berpindah ke kompetitor.

Penelitian ini bertujuan merancang dan membangun sistem informasi ticket support berbasis web dengan pendekatan Customer Relationship Management (CRM) pada tahap retensi. Metode pengembangan yang digunakan adalah waterfall dengan tahapan identifikasi masalah, pengumpulan data, analisis kebutuhan, perancangan sistem, implementasi, dan pengujian fungsional berbasis black box. Sistem dibangun menggunakan framework Laravel, MySQL, dan Metronic UI Template, serta menerapkan Role Based Access Control (RBAC) dengan lima peran pengguna, yaitu admin, manager, engineer, super client, dan client.

Hasil penelitian berupa aplikasi `CorSys Ticket Support CRM` yang menyediakan fitur pencatatan dan pengelolaan tiket dengan alur status terstruktur, pelacakan histori interaksi, unggah lampiran bukti, dashboard kinerja per peran, laporan tiket periodik, invoice manday maintenance, laporan SLA breach, retention dashboard, dan laporan kepuasan pelanggan berbasis rating tiket. Laporan kepuasan pelanggan menampilkan rata-rata rating per klien beserta indikator status kepuasan sebagai instrumen keputusan retensi. Pengujian fungsional menunjukkan seluruh skenario utama berjalan sesuai kebutuhan. Sistem ini tidak hanya menyelesaikan permasalahan operasional helpdesk, tetapi juga menghadirkan beberapa keluaran informasi manajerial yang mendukung evaluasi dan pengambilan keputusan retensi klien secara proaktif.

**Kata Kunci:** sistem informasi, ticket support, helpdesk, customer relationship management, retensi pelanggan, Laravel, RBAC, kepuasan pelanggan

---

# ABSTRACT

**Design and Development of a CRM-Based Ticket Support Information System to Improve Customer Retention at PT Intisoft Mitra Sejahtera**

PT Intisoft Mitra Sejahtera is an information technology company specializing in banking and digital financial solutions with more than 51 active clients from the BPR, BPRS, commercial banks, cooperatives, and multifinance segments. Following system implementation, the company faces challenges in managing technical support services in a structured manner. The complaint handling process is still carried out through personal conversations, emails, and instant messages, resulting in scattered data, undocumented history, difficulty monitoring handling status, and the absence of aggregate data to measure client satisfaction. This situation increases the risk of declining client loyalty and potential client churn.

This research aims to design and develop a web-based ticket support information system using a Customer Relationship Management (CRM) approach focused on the retention phase. The development method used is the waterfall model, with stages covering problem identification, data collection, requirements analysis, system design, implementation, and black box functional testing. The system was built using the Laravel framework, MySQL, and the Metronic UI Template, and implements Role Based Access Control (RBAC) with five user roles: admin, manager, engineer, super client, and client.

The result of this research is the `CorSys Ticket Support CRM` application, which provides structured ticket management with a defined status workflow, interaction history tracking, evidence attachment uploads, role-based performance dashboards, periodic ticket reports, maintenance manday invoices, an SLA breach report, a retention dashboard, and a customer satisfaction report based on ticket ratings. The customer satisfaction report displays average ratings per client along with satisfaction status indicators as an instrument for retention decision-making. Functional testing confirms that all primary scenarios perform as required. The system not only resolves operational helpdesk problems but also delivers multiple managerial information outputs that support proactive client retention evaluation and decision-making.

**Keywords:** information system, ticket support, helpdesk, customer relationship management, customer retention, Laravel, RBAC, customer satisfaction
