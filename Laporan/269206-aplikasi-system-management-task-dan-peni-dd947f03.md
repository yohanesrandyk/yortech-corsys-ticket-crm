_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

**ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

# **APLIKASI SYSTEM MANAGEMENT TASK DAN PENILAIAN KERJA (KPI) PADA PT INTISOFT MITRA SEJAHTERA** 

## **Maria Ocktaviani Zega[1] , Desi Chandrika[2] , Ricki Siswanto[3] , Febrianti Supardinah[4]** 

141814120005@student.mercubuana.ac.id, 241814120189@student.mercubuana.ac.id, 341814120150@student.mercubuana.ac.id, 4febrianti.supardinah@gmail.com[1,2,3,4 ] Universitas Mercubuana Jakarta 

## **Abstrak** 

Tujuan penelitian ini adalah untuk membuat sebuah aplikasi yang dapat memberikan manfaat bagi PT Intisoft Mitra Sejahtera dalam mengelola tiket yang disampaikan oleh _client_ , mengatur kebijakan modifikasi program, dan dapat melihat penilaian terhadap kinerja karyawan yang mengerjakan tiket serta mempermudah _client_ dalam mendapatkan informasi yang cepat mengenai kendala yang mereka alami dengan mengubahnya menjadi tiket pada aplikasi tersebut. Metode penelitian yang digunakan yaitu dengan cara melakukan analisis (survei sistem berjalan, wawancara, dan observasi) dan metode perancangan _(UML),_ metode _testing (Black box testing)_ . Analisis dilakukan dengan cara melakukan studi lapangan dan melakukan wawancara kepada Direktur PT Intisoft Mitra Sejahtera beserta divisi yang terkait dalam rencana pembuatan aplikasi ini. Hasil yang dicapai yaitu aplikasi _web_ dan _android_ yang berfungsi untuk mengelola _task_ dan penilaian kerja yang dapat membantu mengawasi, serta mendokumentasikan permasalahan yang ada pada perusahaan dan juga menilai kinerja karyawan dalam menangani laporan permasalahan yang telah dilaporkan oleh _client._ 

**Kata kunci:** Manajemen tugas, _UML, Key Performance Indikator_ 

## **Abstract** 

The purpose of this study is to create an application that can provide benefits to PT Intisoft Mitra Sejahtera in managing the tickets delivered by the client, arrange program modification policies, and can see the assessment of the performance of employees who work on the ticket and facilitate the client in obtaining quick information about obstacles which they experience by turning it into a ticket on the application. The research method used is by conducting an analysis (walking system survey, interview, and observation) and design method (UML), testing method (Black box testing). The analysis is carried out by conducting field studies and conducting interviews with the Director of PT Intisoft Mitra Sejahtera along with related divisions in the plan for making this application. The results achieved are web and android applications that function to manage work assignments and assessments that can help oversee, and document problems that exist in the company and also assess employee performance in handling reports of problems reported by the client. **Keywords:** Task Management, UML, Key Performance Indikator 

## **1. Pendahuluan** 

_Core banking_ bisa didefinisikan sebagai penyediaan produk dan layanan perbankan melalui _platform_ elektronik seperti ATM, Internet perbankan dan seluler atau terlepas dari kecurangan (Nitsure, 2003). Karenanya pelanggan dapat mengakses akun mereka dari cabang bank mereka, terlepas dari cabang mana rekening dibuka. Saat ini transaksi dalam kehidupan sehari ± hari sudah banyak yang menggunakan transaksi non tunai maka transaksi didalam bank pun sangatlah banyak sehingga dapat mengakibatkan terjadinya kesalahan dalam penginputan data atau pemberian informasi. 

Sekarang, solusi _Core banking (CBS)_ membantu proses _front-end_ dan _back-end_ otomatis dari bank mencapai pemrosesan terpusat dan halus. Aplikasi ini menawarkan satu tampilan pelanggan dan memfasilitasi otomatisasi lintas saluran pengiriman. Konsep _CBS_ telah membantu bank menjadi toko serba ada untuk semua kebutuhan keuangan pelanggan ritel dan korporat dengan menawarkan berbagai layanan dalam satu atap[1]. 

Dikarenakan banyaknya _client_ yang dimiliki PT Intisoft Mitra Sejahtera maka tidak jarang saat menangani permasalahan yang terjadi banyak hal yang terlewatkan sebagai contoh: saat ini sangat sulit untuk manajemen masalah yang terjadi pada _client_ . Metode saat ini yang di gunakan adalah menggunakan _Whatsapp_ group. Hal ini sangat menyulitkan untuk merekap _complain_ mana yang sudah tertangani, yang sedang di tangani, dan yang belum tertangani. Sering terjadi _client_ pun memaksa segera diselesaikan walaupun hal tersebut bukanlah sifat SLA yang harus segera di tangani seperti permintaan mereka. Permasalahan selanjutnya yang timbul adalah untuk _maintenance source_ 

**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 306 

_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

## **ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

aplikasi. Dikarenakan manajemen menggunakan _Powerbuilder_ dalam pengembangan maka sulit untuk menggunakan aplikasi _source version control (SVC)_ sehingga seringkali dalam perekapan dan _update_ aplikasi ke _client_ menimbulkan masalah-masalah akibat versi yang tertumpuk atau pun kurangnya _update_ secara _database/library_ aplikasi yang terkait dalam perubahan/perbaikan lainnya. 

Dalam Penilaian kerja karyawan manajemen sangatlah berpengaruh, bila penilaian tersebut dianggap tidak adil atau tidak memiliki dasar penilainan maka penilaian tersebut dapat membuat kinerja karyawan menurun bahkan dapat menyebabkan keluar masuknya karyawan. Tidak jarang pula penilaian karyawan menjadi permasalahan antar karyawan yang menyebabkan tidak nyamannya lingkungan kerja. 

## **2. Metode** 

## **2.1. Metodologi Penelitian** 

Metode pengembangan sistem yang digunakan yaitu metode System Development Life Cycle (SDLC). System Development Life Cycle adalah seluruh proses yang membangun, menyebarkan, menggunakan dan memperbarui sistem informasi. Dengan metode SDLC Proses pengembangan sistem menjadi lebih mudah diterapkan dan diaplikasikan sehingga pengembangan lebih mudah dijadwalkan dan dikontrol [2]. Berikut tahap penelitian yang dilakukan: 

Tabel 1. Tahapan Penelitian 

|Kegiatan|Rincian Kegiatan|
|---|---|
|Perencanaan|Identifikasi permasalahan<br>Penjadwalan pengerjaan|
||Wawancara|
|Pengumpulan Data|Observasi|
||Studi literatur|
||Analisa sistem berjalan|
|Analisa|Analisis PIECES|
||Analisa perangkat keras dan perangkat lunak|
|Perancangan|Perancangan basisdata<br>Perancangan antarmuka|
||Pembuatan basisdata|
|Implementasi|Pembuatan antarmuka|
||Pengkodean program|



## **1. Perencanaan dan Penjadwalan** 

Pada tahap ini penulis mengidentifikasi permasalahan dengan membuat latar belakang, perumusan masalah, ruang lingkup dan mencari tujuan dan manfaat pada penelitian ini. Setelah itu penulis menentukan jadwal pengerjaan penelitian ini. 

## **2. Pengumpulan data** 

Penulis melakukan wawancara dengan mengajukan pertanyaan secara lisan kepada seluruh staff yang terkait tentang _manajemen task_ dan penilaian kinerja untuk mendapatkan gambaran umum perusahaan tentang sistem penanganan masalah dan penilaian kinerja pada perusahaan. Setelah itu penulis melakukan pengamatan langsung pada PT. Intisoft Mitra Sejahtera beserta client untuk mendapatkan data dan informasi yang dibutuhkan. Studi lapangan ini meliputi pengambilan data melalui dokumen tertulis maupun elektronik dari PT. Intisoft Mitra Sejahtera. Penulis juga melakukan studi literatur dengan cara mencari sumber-sumber yang berhubungan dengan manajemen task dan penilaian kinerja yang diangkat dalam penelitian. Studi literatur yang dilakukan didapat dari berbagai sumber, jurnal, buku dokumentasi, internet dan pustaka. 

## **3. Analisa** 

Pada tahap analisa , penulis melakukan analisa sitem berjalan saat ini. Kemudian melakukan analisis _PIECES_ untuk memperoleh pokok permasalahan yang lebih spesifik. Selanjutnya penulis menganalisa kebutuhan fungsional dari sistem yang akan dikembangkan dengan menggunakan _usecase diagram, activity diagram,_ dan _class diagram_ . Serta menganalisa kebutuhan perangkat keras dan perangkat lunak yang dibutuhkan sistem. 

## **4. Perancangan** 

Pada tahap perancangan, penulis akan mulai merancang permodelan sistem dengan _UML_ dan basis data sistem yang akan dikembangkan. Kemudan setelah itu, penulis akan mulai membuat racangan antarmuka pengguna yang akan menampilkan tampilan aplikasi. 

**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 307 

_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

## **ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

## **5. Implementasi** 

Pada tahap ini, penulis mulai membuat basis data dengan bahasa _postgreSQL_ . Kemudian setelah itu penulis akan mulai melakukan pengkodean program dengan _laravel_ untuk _web_ serta _Android Studio_ untuk aplikasi androidnya. Setelah selesai diimplementasikan maka penulis melakukan _testing_ pada aplikasi tersebut. 

## _**2.2.**_ **Analisis** _**PIECES**_ 

PIECES adalah untuk mengoreksi atau memperbaiki sistem informasi bagi pengambil keputusan dalam suatu organisasi. Berikut ini daftar identifikasi masalah yang sesuai dengan yang dihadapi oleh perusahaan [3]: 

||Tabel 2. Analisis_Pieces_|Tabel 2. Analisis_Pieces_|
|---|---|---|
|Aspek|Kendala|Solusi|
|_Performance_|Pembagian<br>tugas<br>yang<br>tidak<br>merata|Dibuatkan fitur_[handle ticket]_yang|
||sehingga ada_Staff_yang pekerjaannya|membantu<br>divisi<br>IT<br>dalam|
||menjadi_overload_dan proses penyelesaian|mengerjakan tiket yang sudah|
||jadi<br>tidak<br>sesuai<br>dengan<br>permintaan|mereka<br>handle<br>sendiri,<br>dan|
||sehingga<br>banyak<br>mengalami<br>proses|melihat ada berapa tiket yang ia|
||_review._|handle<br>dan<br>sejauh<br>mana|
|||pengerjaannya.|
|_Information_|client tidak bisa mengetahui siapa yang|Adanya Dashboard client yang|
||sedang mengerjakan masalah yang sudah|memperlihatkan<br>siapa<br>yang|
||dilaporkan<br>dan<br>sudah<br>sampai<br>mana|mengerjakan<br>laporan|
||pengerjaannya.<br>Dan<br>client<br>kurang|permasalahan dan sudah sampai|
||memahami<br>kejelasan<br>penggunaan|sejauh mana, serta client dapat|
||mandays.|melihat sisa mandaysnya.|
|_Economy_|Dengan semakin banyaknya client yang|Dengan<br>adanya<br>aplikasi<br>ini|
||ditangani dengan biaya yang berbeda-beda|perhitungan biaya mandays akan|
||setiap<br>client,<br>seringkali<br>sulit<br>dalam|lebih jelas sesuai dengan adanya|
||melakukan control biaya yang seharusnya|MOU maintenance di awal. Client|
||menjadi beban client terutama dalam biaya|pun<br>bisa<br>mengetahui<br>sisa|
||Mandays Free setiap 1 tahun Maintenance|mandaysnya dan mereka bisa|
||dan tidak ada perhitungan biaya mandays|mengetahui bahwa memerlukan|
||yang jelas baik dari sisi client maupun|biaya untuk modifikasi program|
||manajemen.|apabila mandaysnya habis.|
|_Control_|Dengan semakin banyaknya client yang|Dibuatkan sistem manajemen task|
||ditangani<br>dengan<br>permasalahan<br>yang|untuk melihat banyaknya tiket|
||berbeda-beda setiap client, Saat ini sangat|yang<br>sudah<br>di<br>post,<br>sudah|
||sulit untuk memanage masalah yang terjadi|dikerjakan, atau belum terhandle.|
||pada<br>client.<br>Dengan<br>menggunakan|Agar proses dokumentasi menjadi|
||Whatsapp<br>sangat<br>menyulitkan<br>untuk|terkontrol.|
||merekap complain mana yang sudah||
||tertangani, yang sedang di tangani, dan||
||yang belum tertangani.||
|_Efficiency_|Pembuatan laporan permasalahan masih|Dibuatkan fitur_[create tiket]_agar|
||menggunakan via whatsapp sehingga ada|client dapat mudah melaporkan|
||beberapa pesan yang sering kali terlewat|permasalahan pada aplikasi yang|
||dan tidak terbaca.|sudah diimplementasikan.|
|_Services_|Dengan sistem yang berjalan sekarang|Dengan adanya aplikasi ini alur|
||perubahan belum bisa tersusun dalam|pengerjaan<br>suatu<br>masalah|
||sebuah dokumen sehingga sangat sulit|menjadi sangat terarah . dan QA|
||untuk memastikan apakah aplikasi sudah|dapat bekerja dengan baik dan|
||sesuai dengan permintaan client atau|mampu<br>memastikan<br>aplikasi|
||belum, sehingga menimbulkan banyak|tersebut sesuai permintaan client.|
||complain dari client , karna aplikasi belum||
||stabil dan menimbulkan error di sisi yang||
||lain .||



**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 308 

_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

## **ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

## _**2.3.**_ **Penelitian Terkait** 

Penelitian terkait atau penelitian terdahulu adalah salah satu acuan bagi peneliti dalam melakukan penelitian. Penelitian terdahulu dapat menjadi referensi atau pembanding serta pembeda bagi penelitian yang dilakukan saat ini untuk mengefisienkan dan mengefektifkan pengembangan ilmu pengetahuan. 

Penelitian [4] Menjelaskan bagaimana cara mengembangkan aplikasi dengan metode pengembangan _SDLC_ sehingga dapat membangun aplikasi _Mylibrary_ Telkomsel yang mampu melakukan proses pengelolaan informasi dan proses pengarsipan dokumen yang dapat dilakukan dengan terkomputerisasi dan dokumen tersimpan dalam basis data secara teratur. 

Penelitian terkait manajemen task dan KPI telah dilakukan oleh beberapa peneliti antara lain [5]-[10]. Penelitian oleh [5] mengusulkan aplikasi berbasis _web_ mampu mencatat data _user_ , proyek, _task_ , waktu yang dapat digunakan sebagai alternatif dalam manajemen tugas 

Penelitian oleh [6] berfokus pada _Tracking_ Insinyur yang akan melakukan proses tugas pemeliharaan, tugas distribusi ke divisi yang relevan serta proses pemantauan dan hasilnya, maka akan mendapatkan laporan terkait kinerja Insinyur dan dapat diambil tindakan _tracking_ akan masalah pada masa depan. 

Penelitian oleh [7] memberikan gambaran bahwa dengan menerapkan metode _360 degree_ dalam menentukan perpanjangan kontrak kerja pegawai dapat memberikan hasil berupa keputusan penilaian kinerja pegawai khususnya pegawai kontrak yang berupa pernyataan bahwa pegawai dapat melanjutkan kontrak kerja atau tidak dapat melanjutkan kontrak kerja berdasarkan nilai kualitatif yang diperoleh dari hasil akhir penilaian kinerja pegawai yang dinilai. 

Penelitian oleh [8] menjelaskan bahwa sistem PMB Akademi akan mempermudah dalam mengkoordinasi panitia-panitia penerima mahasiswa baru dengan memaksimalkan sumber daya manusia yang ada untuk mencapai suatu tujuan tertentu. Selain itu dengan memanfaatkan sistem ini dapat mengetahui kinerja dari stakeholders dalam mencapai suatu target. 

Penelitian oleh [9] mengusulkan aplikasi _web_ yang membantu tim manajemen dan pihak manajemen dalam proses menjalankan kegiatan dari kerjasama dengan Dokter-Dokter Referal sehinngga dapat menghasilkan _profit_ yang maksimal dari pasie-pasien yang dirujuk oleh Dokter-Dokter referal. Menu-menu aplikasi seperti _Report, Dashboard_ yang ada pada aplikasi ini sangat berfungsi untuk memantau dan memberikan informasi _Performance_ dari tiap-tiap Dokter Referal dengan cepat dan mudah dianalisa oleh manajemen. 

Penelitian oleh [10] menjelaskan bahwa dengan metode _SCOR_ diperoleh 36 _Key Performance Indicator_ yang dapat disesuikan dengan model _SCOR_ yaitu _plan, source, deliver, make_ (process), dan _return._ Hasil pembobotan dengan menggunakan pembobotan _AHP_ pada hierarki tingkat 1 yang memiliki bobot tertinggi adalah _make_ (process) dengan nilai bobot 0,534. Pada hierarki tingkat 2 bobot tertinggi terdapat pada variabel _reliability_ dengan total bobot 0,739. Sedangkan nilai bobot tertinggi pada hierarki tingkat 3 ( _Key Performance Indicator_ ) adalah pada _KPI_ 24 Kehandalan kinerja karyawan dalam mengolah menjadi produk jadi dengan total bobot 0,180. Hasil ini dapat digunakan untuk penelitian selanjutnya yakni mengukur kinerja rantai pasok dari sebuah organisasi atau perusahaan. 

Penelitian diatas merupakan penelitian terkait yang dapat digunakan untuk menyelesikan penelitian ini. Bedasarkan penelitian di atas, belum ada yang menggabungkan sistem _task management_ dengan _KPI_ ke dalam satu aplikasi. 

## **3. Hasil dan Pembahasan** 

**Hasil pengembangan** AplikasiI Sistem Management Task dan Penilaian Kerja (KPI) pada PT Intisoft Mitra Sejahtera digambarkan pada bentuk Unified Modeling Language (UML) dan User Interface (UI). 

Pada usecase diagram menggambarkan adanya beberapa aktivitas user dengan aplikasi antara lain _View Ticket History, Add Ticket, Close and Rating Ticket, View List Ticket, Approve Invoice, View Report, Update Ticket History, Get Ticket, Update Status QA Ticket, Check dan Plot Ticket, Create Invoice Development, Create_ Log Modifikasi, _Verified_ Log Modifikasi, dan _View Log Modifikasi_ seperti yang digambarkan pada Gambar 1. 

**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 309 

_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

## **ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

**Gambar 1.** _Use Case Diagram_ 

Hal pertama yang harus dilakukan untuk mengakses aplikasi ini yaitu _Login_ dengan cara memasukan username dan password. Aktivitas _View Ticket History_ dilakukan untuk dapat melihat _history ticket_ yang sudah dan belum dikerjakan. _Aktivitas Add Ticket untuk dapat_ membuat ticket laporan permasalahan atau modifikasi aplikasi. Pada aktivitas _Close and Rating Ticket, Client_ dapat menyelesaikan ticket dan melakukan penilaian atas ticket yang telah dikerjakan dengan memberikan rating kepada IT staff yang mengerjakan tiket tersebut. Aktivitas _View List Ticket_ dilakukan oleh _Client_ dan _QA_ untuk melihat _ticket_ mana yang sudah sudah terselesaikan dan yang belum terselesaikan. Aktivitas _Approve Invoice_ dilakukan oleh client  untuk dapat menyetujui _invoice_ yang sudah dibuat oleh admin. Pada tahap ini, admin harus membuat invoice bedasarkan sisa mandays dan jenis tiket yang dilaporkan. 

Aktivitas _View Report_ dilakukan oleh Management  untuk dapat dapat melihat _report_ aplikasi baik penilaian maupun _ticketing._ Dengan _report_ ini maka management dapat membuat perhitungan terkait  penilaian karyawan bedasarkan kinerja karyawan dalam mengatasi permasalahan. Pada aktivitas _Update Ticket History, c_ lient harus melakukan add _ticket_ dan development/support mengambil _ticket_ laporan permasalahan, melakukan pengerjaan sampai client melakukan close dan memberikan rating _maka_ history _ticket_ akan terupdate otomatis dan dapat melihat sampai mana permasalahan yang dilaporkan ditangani. Aktivitas _Get Ticket_ dilakukan oleh Development, Support untuk mengambil tiket permasalahan yang sudah dibuat oleh Client. Aktivitas _Update Status QA Ticket_ dilakukan oleh QA untuk melakukan update status QA terkait program yang sudah ditesting dan akan diimplementasikan ke Client. Aktivitas _Check dan Plot Ticket_ dilakukan oleh Admin untuk melakukan pengecekan dan melakukan pembagian tiket ke bagian yang dituju yaitu Development atau Support sesuai kategori tiket yang dilaporkan. Pada aktivitas _Create Invoice Development_ dilakukan oleh Admin untuk melakukan pembuatan invoice terkait pengembangan. Nantinya invoice ini akan diterima oleh client untuk persetujuan pengembangan atau modifikasi aplikasi. 

Aktivitas _Create_ Log Modifikasi dilakukan oleh Development, Support untuk melakukan log modifikasi untuk melihat apa saja yang dimodifikasi atau ditambahkan dalam sebuah program. Aktivitas _Verified_ Log Modifikasi dilakukan oleh Head IT untuk memverifikasi file update source code dan memastikan bahwa _source_ program telah diterima dan siap diimplementasikan ke _Client. Dan pada aktivitas View Log Modifikasi_ Management, Support, QA, Development, Head IT dapat melihat melihat log versi modifikasi program. Bedasarkan aktivitas diatas maka diperlukan adanya class diagram untuk menggambarkan struktur data pada aplikasi yang dapat dilihat pada gambar 2. 

**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 310 

_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

## **ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

**Gambar 2.** _Class Diagram_ 

Pada aplikasi web proses _ticketing_ diatur oleh sistem mulai dari _add ticket_ sampai klien menutup dan memberi _rating_ tiket. Aplikasi ini juga dapat mengelola mandays dari menambahkan modifikasi sampai persetujuan faktur oleh klien. Dan untuk log auditrail ketika IT _push source code_ aplikasi, sistem akan menampilkan Daftar Log Modifikasi yang belum diverifikasi oleh Kepala IT dan Kepala IT dapat memverifikasi data jika _source code_ untuk update telah diterima. Jika sudah diverifikasi, sistem akan memperbarui status di log dan menyatakan bahwa log telah diverifikasi. IT dapat menarik laporan modifikasi log untuk menjadi panduan dalam mengimplementasikan pembaruan aplikasi berikutnya. 

**Gambar 3.** _Dashboard_ Aplikasi _Client_ 

**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 311 

_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

## **ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

**Gambar 4.** _Menu Add log Auditrail_ 

**Gambar 5.** _Menu Add Project_ 

**Gambar 6.** Daftar _Detail_ Tiket 

Aplikasi Android ditujukan bagi para _developer_ untuk dapat memperoleh informasi tiket sepenuhnya. dalam aplikasi ini pengembang dapat melihat beberapa tiket masuk, pemberitahuan tiket, dan rincian tiket. Aplikasi android ini dibangun dengan tujuan proses penanganan yang cepat sesuai dengan prioritas dan jadwal yang ditentukan. 

**Gambar 7.** Tampilan Aplikasi _Android_ 

**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 312 

_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

## **ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

## **4. Kesimpulan dan Saran** 

## **4.1 Kesimpulan** 

Kesimpulan dari penelitian ini adalah : 

1. Aplikasi yang dibuat lebih terintegasi dibanding sebelumnya yang masih menggunakan _Whatsapp Group._ Pembuatan tiket di _client_ sudah sistematis sehingga _client_ dengan mudah membuat pengaduan masalah. Tiket yang masuk segara dapat ditangani  oleh PT Intisoft Mitra Sejahtera di bagian yang sesuai. Dan proses penanganan masalah tersebut dapat dimonitor yang belum ditangani sampai yang sudah diselesaikan. 

2. Pada aplikasi ini terdapat modul _mandays_ sehingga perhitungan biaya _mandays_ akan lebih jelas sesuai dengan adanya _MOU maintenance_ di awal. _Client_ pun bisa mengetahui sisa _mandays_ nya dan mereka bisa mengetahui apakah memerlukan biaya untuk modifikasi program jika _mandays_ nya habis. 

3. Aplikasi ini juga menampilkan modul _List Log Modification_ sehingga : 

   - a. Kepentingan _Head IT_ dalam memonitor kinerja masing-masing _developer_ dapat dilakukan dengan baik. Modul ini mengharuskan _Head IT_ menverifikasi seluruh kegiatan perubahan _script, coding,_ dan lainnya pada masing-masing _developer._ 

   - b. Saat ada kendala pada proses _monitoring_ tersebut dan _developer_ sebelumnya tidak ada, maka pencatatan Log Modifikasi ini dapat menjadi acuan _developer_ lain yang menggantikannya. 

4. Adanya _Mobile Application_ yang dibangun untuk para _developer_ menghasilkan informasi yang cepat terhadap tiket yang masuk, sehingga proses penanganan bisa cepat sesuai dengan prioritas dan _timeline_ yang ditentukan. 

5. Dengan proses yang lebih terstruktur maka pembuatan _report_ dan _dashboard_ dapat dibuat  dari segala dimensi, penilaian kerja akan menjadi lebih objektif karna manajemen dapat melihat detail sebagai bahan perhitungan penilaian kinerja karyawan. 

## **4.2 Saran** 

Adapun saran yang perlu ditambahkan untuk pengembangan aplikasi selanjutnya, yaitu : 

1. Desain tampilan perlu ditingkatkan agar lebih menarik. 

2. Menambahkan beberapa fitur aplikasi WEB pada aplikasi android agar kinerja para _developer_ menjadi lebih efisien. 

3. Menambahkan perhitungan KPI ke dalam sistem agar sistem penilaian kerja menjadi lebih  efektif dan efisien. 

## **Daftar Pustaka** 

- [1] Giddalah, Rapallo, ³Customer Preference Attributes In The Usage Of Core Banking Service: An Emperical Investigation.´ International Journal of Social Sciences and Management., Vol. 1, pp. 108-112, 2014. 

- [2] Satzinger, W, J., Jackson, B, R., dan Burd, D, S. ³SYSTEMS ANALYSIS AND DESIGN IN A CHANGING WORLD´. Boston: Cengage Learning, 2012. 

- [3] W��-DPHV��³Systems Analysis and Design: Traditional, Best Practices 4th Ed.´ Texas: Texas Tech University, 2012. 

- [4] R. Sahara , H. Prastiawan dan D. Rizal��³5DQFDQJ�%DQJXQ�6LVWHP�,QIRUmasi Mylibrary 7HONRPVHO�%HUEDVLV�:HEVLWH��6WXGL�.DVXV��37��7HOHNRPXQLNDVL�6HOXODU�´�-XUQDO�)RUPDW., vol  6 , No. 2, pp. 106-118, 2016. 

- [5] W. Arsal, T. Brotoharsono, dan F. Hepanie��³$SOLNDVL�7DVN�0DQDJHU�%HUEDVLV�:(%´��MXUQDO� Fakultas Ilmu Terapan Universitas Telkom, 2011. diakses dari: https://openlibrary.telkomuniversity.ac.id/pustaka/files/97700/resume/aplikasi-taskmanager-berbasis-web.pdf 13 November 2018. 

- [6] A. A. Puteri , Tursina ,dan  A. S. Sukamto��³6LVWHP�3HQGXNXQJ�.HSXWXVDQ�3HQLODLDQ�.LQHUMD� Pegawai dHQJDQ�0HWRGH�����'HJUHH�´�-XUQDO�7HNQLN�,QIRUPDWLND�8QLYHUVitas Tanjungpura. 2015. 

diakses dari : 

http://download.portalgaruda.org/article.php?article=382683&val=2313&title=Sistem%20Penduk ung%20Keputusan%20Penilaian%20Kinerja%20Pegawai%20dengan%20Metode%20360%20 Degree 12 November 2018. 

- [7] A. Wardhana dan I. Wiati��³$SSOLFDWLRQ�2I�7DVN�0DQDJHPHQW�DQG�7UDFNLQJ�(QJLQHHU�DW�37�� Prodata System Technology Based RQ�:(%´��,QWHUQDWLRQDO�5HVHDUFK�-RXUQDO�RI�&RPSXWHU� Science (IRJCS)., vol. 4, No. 1, pp. 41-39, 2017. 

**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 313 

_p-ISSN  2087-1716 e-ISSN 2548-7779_ 

## **ILKOM  Jurnal  Ilmiah  Volume  10  Nomor 3  Desember 2018** 

- [8] M. S. Hapudin and Jani Sujatmoko��³3HUDQFDQJDQ�3URJUDP�3URMHFW�0DQDJHPHQW�%HUEDVLV� $QGURLG�SDGD�6LVWHP�30%´��-XUQDO�,&7�3HQelitian dan Penerapan Teknologi AKADEMI TELKOM SANDHY PUTRA Jakarta, 2017. diakses dari :  http://ejournal.akademitelkom.ac.id/index.php/ictjurnal/article/download/64/46 18 November 2018. 

- [9] Ardiansyah dan  Z. Alamsyah��³3HUDQFDQJDQ�6LVWHP�3HQJHORODDQ�'RNWHU� Referal PT. 1LWUDVDQDWD�'KDUPD´ Jurnal Format., vol. 6, no. 1, pp. 27-38, 2017. 

- [10] $ULDQL��0��8O\D��GDQ�$��$��-DNIDU���������³3HQHQWXDQ�GDQ Pembobotan Key Performance Indicator (KPI) Sebagai Alat Pengukuran Kinerja Rantai Pasok Produksi Keju Mozarella di CV. %UDZLMD\D�'DLU\�,QGXVWU\´�$*52,NTEK., vol. 11, no 1, pp. 27-36, 2017. 

**Copyright © 2018 ² ILKOM Jurnal Ilmiah -- All rights reserved |** 314 

