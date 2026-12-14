<?php

/**
 * Sumber data konten presentasi.
 *
 * Semua teks diambil dari PLAN.md. Nilai yang belum tersedia ditandai secara
 * eksplisit sebagai "belum tersedia" dan tidak diisi dengan asumsi.
 */
return [
    'identity' => [
        'presenter' => 'I Gusti Ngurah Damar Datta Nararya',
        'nis' => '7493',
        'school' => 'SMK TI Bali Global Denpasar',
        'company' => 'PT. Indo Apps Solusindo',
        'period' => 'Juli–Desember',
        'title' => 'Website Presentasi Laporan PKL',
    ],

    'slides' => [
        [
            'number' => 1,
            'id' => 'cover',
            'label' => 'Cover / Opening',
            'short' => 'Cover',
            'overline' => 'Laporan Praktik Kerja Lapangan',
            'title' => 'Website Presentasi Laporan PKL',
            'preview' => 'cover',
        ],
        [
            'number' => 2,
            'id' => 'latar-belakang',
            'label' => 'Latar Belakang',
            'short' => 'Latar Belakang',
            'overline' => 'Latar Belakang',
            'title' => 'PKL menjadi jembatan antara sekolah dan dunia kerja',
            'preview' => 'background',
        ],
        [
            'number' => 3,
            'id' => 'sejarah-perusahaan',
            'label' => 'Sejarah Perusahaan',
            'short' => 'Sejarah',
            'overline' => 'Sejarah Perusahaan',
            'title' => 'Dari gagasan profesional muda menjadi mitra teknologi informasi',
            'preview' => 'history',
        ],
        [
            'number' => 4,
            'id' => 'profil-perusahaan',
            'label' => 'Profil Perusahaan',
            'short' => 'Profil',
            'overline' => 'Profil Perusahaan',
            'title' => 'Mengenal PT. Indo Apps Solusindo',
            'preview' => 'profile',
        ],
        [
            'number' => 5,
            'id' => 'perjalanan-pkl',
            'label' => 'Perjalanan Kegiatan PKL',
            'short' => 'Perjalanan PKL',
            'overline' => 'Perjalanan Kegiatan PKL',
            'title' => 'Enam bulan perjalanan praktik kerja lapangan',
            'preview' => 'timeline',
        ],
        [
            'number' => 6,
            'id' => 'aplikasi-tools',
            'label' => 'Aplikasi dan Tools',
            'short' => 'Tools',
            'overline' => 'Aplikasi dan Tools',
            'title' => 'Persiapan lingkungan pengembangan',
            'preview' => 'tools',
        ],
        [
            'number' => 7,
            'id' => 'instalasi-laravel',
            'label' => 'Proses Instalasi Laravel',
            'short' => 'Instalasi',
            'overline' => 'Proses Instalasi Laravel',
            'title' => 'Tahapan instalasi yang terdokumentasi',
            'preview' => 'process',
        ],
        [
            'number' => 8,
            'id' => 'perancangan-uiux',
            'label' => 'Perancangan UI/UX',
            'short' => 'UI/UX',
            'overline' => 'Perancangan UI/UX',
            'title' => 'Desain sebagai jembatan antara ide dan implementasi',
            'preview' => 'figma',
        ],
        [
            'number' => 9,
            'id' => 'implementasi-website',
            'label' => 'Implementasi Website',
            'short' => 'Implementasi',
            'overline' => 'Implementasi Website',
            'title' => 'Hasil penerapan proses dan desain',
            'preview' => 'implementation',
        ],
        [
            'number' => 10,
            'id' => 'pembelajaran',
            'label' => 'Pembelajaran Selama PKL',
            'short' => 'Pembelajaran',
            'overline' => 'Pembelajaran Selama PKL',
            'title' => 'Pelajaran teknis dan nonteknis',
            'preview' => 'learning',
        ],
        [
            'number' => 11,
            'id' => 'kesimpulan-saran',
            'label' => 'Kesimpulan dan Saran',
            'short' => 'Kesimpulan',
            'overline' => 'Kesimpulan dan Saran',
            'title' => 'Manfaat PKL dan harapan ke depan',
            'preview' => 'conclusion',
        ],
        [
            'number' => 12,
            'id' => 'closing',
            'label' => 'Closing / Diskusi',
            'short' => 'Closing',
            'overline' => 'Closing / Diskusi',
            'title' => 'Terima Kasih',
            'preview' => 'closing',
        ],
    ],

    'background' => [
        'lead' => 'Perkembangan teknologi menuntut kompetensi nyata, dan PKL menjadi sarana menerapkan ilmu serta mengenal dunia kerja.',
        'quote' => 'PKL menjadi sarana menerapkan ilmu serta mengenal dunia kerja.',
        'blocks' => [
            [
                'label' => 'Teknologi dan kehidupan manusia',
                'text' => 'Teknologi digunakan untuk mencari informasi dan membantu pekerjaan; perkembangan teknologi informasi berlangsung pesat.',
            ],
            [
                'label' => 'Kebutuhan tenaga ahli',
                'text' => 'Diperlukan tenaga terdidik, terampil, dan profesional; SMK TI Bali Global Denpasar terus mengembangkan mutu pendidikan.',
            ],
            [
                'label' => 'Kurikulum dan PKL',
                'text' => 'Peserta didik dituntut memiliki ilmu dan keterampilan; PKL di kelas XI menjadi pelajaran wajib.',
            ],
            [
                'label' => 'Pengalaman dunia kerja',
                'text' => 'PKL melatih sosialisasi, tanggung jawab, adaptasi terhadap tantangan, dan pemahaman pekerjaan sesungguhnya.',
            ],
        ],
    ],

    'history' => [
        'lead' => 'Indo Apps Solusindo tumbuh dari gagasan profesional muda menjadi mitra penyedia produk dan jasa teknologi informasi.',
        'events' => [
            [
                'label' => '2017 — Berdiri',
                'text' => 'Perusahaan berdiri pada tahun 2017 di Denpasar, Bali, dari gagasan sekelompok profesional muda dengan visi menghadirkan solusi teknologi informasi yang relevan.',
            ],
            [
                'label' => 'Awal Perjalanan',
                'text' => 'Mengerjakan proyek aplikasi mobile dan web berskala kecil untuk UMKM dan institusi lokal.',
            ],
            [
                'label' => 'Kepercayaan Mitra',
                'text' => 'Kualitas layanan dan dedikasi membuat perusahaan dipercaya oleh mitra dari sektor pendidikan, kesehatan, hingga e-commerce.',
            ],
            [
                'label' => 'Produk Digital',
                'text' => 'Merancang dan mengimplementasikan aplikasi HRD serta edukasi digital yang digunakan sejumlah institusi pendidikan.',
            ],
            [
                'label' => 'Riset dan Pengembangan',
                'text' => 'Membentuk divisi riset dan pengembangan (R&D) sebagai upaya menghadirkan inovasi teknologi.',
            ],
            [
                'label' => 'Saat Ini',
                'text' => 'Dikenal sebagai mitra penyedia produk dan jasa teknologi informasi; menyelenggarakan pelatihan, workshop, dan konsultasi digital.',
            ],
        ],
        'vision' => 'Perusahaan mengusung visi menjadi leading industry di bidang teknologi informasi di Indonesia dengan menjunjung tinggi integritas, responsibilitas, dan kualitas serta terus mengembangkan solusi digital berbasis TI dan AI.',
    ],

    'profile' => [
        'lead' => 'Profil Indo Apps Solusindo dapat dipahami melalui visi-misi, logo, struktur organisasi, dan produk.',
        'ctas' => [
            [
                'id' => 'visi-misi',
                'label' => 'Visi dan Misi',
                'icon' => 'target',
                'summary' => 'Arah perusahaan dan enam misi untuk mendukung kebutuhan klien, pendidikan, dan komunitas.',
                'meta' => 'Visi + 6 misi',
            ],
            [
                'id' => 'logo-filosofi',
                'label' => 'Logo dan Filosofi',
                'icon' => 'palette',
                'summary' => 'Makna bentuk, warna, dan tulisan Indo Apps sebagai identitas perusahaan.',
                'meta' => '6 poin makna',
            ],
            [
                'id' => 'struktur-organisasi',
                'label' => 'Struktur Organisasi',
                'icon' => 'users',
                'summary' => 'Sepuluh peran yang membentuk struktur organisasi perusahaan.',
                'meta' => '10 peran',
            ],
            [
                'id' => 'produk',
                'label' => 'Produk Perusahaan',
                'icon' => 'layout-grid',
                'summary' => 'Tiga produk digital untuk desa, kafe, dan sekolah.',
                'meta' => '3 produk',
            ],
        ],
        'vision' => 'Mendekatkan dunia aplikasi dan literasi digital ke berbagai perusahaan dan lembaga pemerintahan.',
        'logo_asset' => [
            'id' => 'A02',
            'label' => 'Logo perusahaan belum tersedia',
            'dimensions' => '1:1 · min. 512 px',
        ],
        'structure_asset' => [
            'id' => 'A03',
            'label' => 'Gambar struktur organisasi belum tersedia',
            'dimensions' => '16:9 atau 4:3 · min. 1600 px lebar',
        ],
        'missions' => [
            'Mengembangkan aplikasi dan sistem teknologi informasi yang inovatif untuk memenuhi kebutuhan klien.',
            'Memberikan layanan berkualitas untuk mendukung pelanggan dalam mencapai kesuksesan.',
            'Menjadi pusat keunggulan dalam penelitian dan pengembangan teknologi informasi.',
            'Mendorong pertumbuhan profesional pemangku kepentingan.',
            'Memberikan kontribusi positif kepada sekolah, perguruan tinggi, dan komunitas melalui kolaborasi.',
            'Mendorong gerakan teknologi ramah lingkungan.',
        ],
        'logo_meanings' => [
            'Bentuk simbol geometris: struktur, presisi, kreativitas, dan keterhubungan.',
            'Biru: inovasi, kecerdasan, kepercayaan, dan perkembangan teknologi.',
            'Abu-abu: profesionalisme, stabilitas, dan keseimbangan.',
            'Hitam: ketegasan, kredibilitas, dan profesionalisme.',
            'Tulisan Indo Apps: identitas Indonesia dan orientasi pada pengembangan aplikasi serta teknologi digital.',
            'Perpaduan bentuk dan warna: integrasi kreativitas, kemampuan teknis, inovasi, dan profesionalisme.',
        ],
        'roles' => [
            [
                'name' => 'Founder',
                'description' => 'Founder bertanggung jawab dalam menetapkan visi, misi, dan nilai perusahaan serta mengarahkan strategi pengembangan perusahaan dalam jangka panjang. Selain itu, Founder berperan dalam menjalin hubungan strategis dengan mitra bisnis dan pemerintah, menyetujui kebijakan serta proyek-proyek besar, dan menjadi representasi utama perusahaan di hadapan publik maupun stakeholder. Dalam menjalankan perannya, Founder juga berpartisipasi dalam kegiatan literasi digital untuk memperkuat brand perusahaan, meninjau laporan tahunan, memberikan mentoring kepada tim manajemen, serta menghadiri seminar atau konferensi yang berkaitan dengan pengembangan aplikasi dan teknologi digital.',
            ],
            [
                'name' => 'Direktur',
                'description' => 'Direktur bertanggung jawab dalam mengelola seluruh kegiatan operasional perusahaan serta mengawasi pelaksanaan strategi bisnis yang telah dirumuskan oleh Founder. Direktur juga memimpin rapat eksekutif untuk mengevaluasi kinerja perusahaan, mengambil keputusan terkait proyek, anggaran, dan sumber daya manusia, serta menjadi representasi perusahaan di hadapan publik dan stakeholder. Selain itu, Direktur berperan dalam menjalin kolaborasi dengan berbagai divisi untuk menyelesaikan permasalahan kritis, membantu penyusunan strategi pemasaran dan branding, membangun jaringan bisnis baru melalui kegiatan promosi dan kerja sama, serta menjaga hubungan baik dengan stakeholder.',
            ],
            [
                'name' => 'Direktur I Bidang Kerja Sama, SDM dan Keuangan',
                'description' => 'Direktur I Bidang Kerja Sama, SDM dan Keuangan bertanggung jawab dalam mengelola hubungan kerja sama dengan klien, mitra bisnis, serta lembaga pemerintahan. Jabatan ini juga berperan dalam memastikan stabilitas sumber daya manusia dan keuangan perusahaan melalui perencanaan serta pengelolaan yang efektif, menangani negosiasi kontrak kerja sama dengan mitra strategis, dan menyusun serta memantau laporan kinerja SDM dan keuangan. Selain itu, Direktur I bertugas mengawasi pengelolaan dana perusahaan, mengembangkan program insentif untuk meningkatkan kepuasan klien, berpartisipasi dalam pameran atau expo guna menjalin kemitraan baru, serta memberikan dukungan kepada pihak internal maupun eksternal terkait kebutuhan anggaran.',
            ],
            [
                'name' => 'Direktur II Bidang TI dan Software',
                'description' => 'Direktur II Bidang TI dan Software bertanggung jawab dalam memimpin pengembangan aplikasi, website, dan berbagai sistem digital perusahaan. Jabatan ini juga bertugas mengawasi inovasi teknologi agar sesuai dengan kebutuhan klien dan perkembangan tren industri, mengelola infrastruktur teknologi informasi serta keamanan data perusahaan, dan mengembangkan standar kerja bagi tim pengembang. Dalam mendukung pelaksanaan tugas tersebut, Direktur II juga memberikan pelatihan teknis kepada tim IT internal, membantu menyelesaikan permasalahan teknis yang kompleks, serta menyusun roadmap teknologi untuk mendukung pengembangan perusahaan dalam jangka panjang.',
            ],
            [
                'name' => 'Sekretaris',
                'description' => 'Sekretaris bertanggung jawab dalam mengelola dan mengoordinasikan berbagai kegiatan administrasi perusahaan agar berjalan secara tertib, terstruktur, dan efisien. Dalam menjalankan tugasnya, Sekretaris bertugas mencatat hasil rapat, menyusun notulen, mengatur jadwal pertemuan, serta memastikan seluruh informasi dan komunikasi antara manajemen dengan berbagai departemen tersampaikan secara jelas dan efektif. Selain itu, Sekretaris juga berperan dalam menyusun dan mengelola laporan, mengarsipkan dokumen penting, menangani surat-menyurat, serta memastikan kelengkapan administrasi perusahaan tetap terjaga. Sekretaris turut memberikan dukungan operasional kepada manajemen, membantu mengoordinasikan kebutuhan administrasi antarbagian, dan menjaga kerahasiaan informasi perusahaan. Dengan demikian, Sekretaris memiliki peran penting dalam mendukung kelancaran kegiatan operasional, meningkatkan koordinasi internal, serta membantu menciptakan sistem administrasi perusahaan yang profesional dan terorganisasi.',
            ],
            [
                'name' => 'Staf Administrasi',
                'description' => 'Staf Administrasi bertanggung jawab dalam mengelola dokumen, arsip, serta berbagai kebutuhan administrasi perusahaan guna mendukung kelancaran kegiatan operasional. Jabatan ini juga bertugas mengelola dan mengolah data yang dibutuhkan perusahaan serta menyusun laporan administratif secara berkala setiap bulan. Selain itu, Staf Administrasi turut mengelola inventaris kantor, membantu mempersiapkan kebutuhan logistik untuk rapat maupun acara perusahaan, serta memastikan kegiatan korespondensi dan surat-menyurat berjalan dengan tertib dan lancar.',
            ],
            [
                'name' => 'Programmer',
                'description' => 'Programmer bertanggung jawab dalam mengembangkan aplikasi dan website sesuai dengan kebutuhan serta spesifikasi yang telah ditentukan oleh klien. Programmer juga melaksanakan proses debugging, testing, dan penyusunan dokumentasi teknis, serta berkolaborasi dengan tim desain dan manajemen proyek untuk memastikan hasil pengembangan sesuai dengan tujuan proyek. Selain itu, Programmer turut membantu klien dalam pelatihan teknis penggunaan produk, memberikan dukungan teknis terhadap permasalahan aplikasi setelah peluncuran, mengembangkan fitur tambahan sesuai permintaan klien, serta menyusun panduan penggunaan aplikasi.',
            ],
            [
                'name' => 'Software Engineer',
                'description' => 'Software Engineer bertanggung jawab dalam merancang dan mengembangkan arsitektur perangkat lunak serta mengintegrasikan berbagai solusi teknologi kompleks ke dalam proyek perusahaan. Jabatan ini juga berperan dalam mengawasi penerapan standar penulisan kode (coding standards) yang digunakan oleh programmer serta melakukan riset dan pengembangan terhadap teknologi baru. Selain itu, Software Engineer turut mendukung tim TI dalam menyelesaikan permasalahan infrastruktur sistem, membantu pengembangan prototipe untuk klien, serta melakukan optimasi terhadap performa aplikasi dan sistem agar dapat berjalan secara efektif dan optimal.',
            ],
            [
                'name' => 'Data Analyst',
                'description' => 'Data Analyst bertanggung jawab dalam mengumpulkan, menganalisis, dan menginterpretasikan data guna mendukung proses pengambilan keputusan perusahaan maupun klien. Jabatan ini juga bertugas menyusun laporan berdasarkan kebutuhan data, mengidentifikasi tren serta pola yang relevan untuk mendukung strategi bisnis, dan menghasilkan informasi yang dapat digunakan sebagai dasar evaluasi. Selain itu, Data Analyst berkolaborasi dengan tim pemasaran untuk menganalisis efektivitas kampanye digital, mendukung proyek internal melalui insight berbasis data, membantu pengembangan dashboard visualisasi data, serta menyusun dokumentasi data sebagai referensi untuk proyek mendatang.',
            ],
            [
                'name' => 'Peserta Magang atau Praktik Kerja Lapangan',
                'description' => 'Peserta Magang atau Praktik Kerja Lapangan (PKL) bertanggung jawab dalam mendukung kegiatan operasional perusahaan sesuai bidang studi dan keahlian masing-masing di bawah supervisi pembimbing. Tugasnya meliputi membantu pengembangan aplikasi dan website, mengelola data serta dokumen administrasi, menyelesaikan tugas atau proyek yang diberikan, dan mendukung kegiatan promosi serta branding perusahaan. Selain itu, peserta juga membantu pelaksanaan workshop atau kegiatan perusahaan, penyusunan laporan dan materi presentasi, serta memberikan dukungan teknis dasar sesuai arahan pembimbing, dengan tetap mematuhi peraturan dan menjaga kerahasiaan data perusahaan.',
            ],
        ],
        'products' => [
            [
                'name' => 'BUMDES Desa Paksebali Klungkung',
                'type' => 'Apps Development Desa',
                'asset' => 'A04',
                'asset_label' => 'Foto produk BUMDES belum tersedia',
                'dimensions' => '16:10 · min. 1200 px lebar',
            ],
            [
                'name' => 'Cafe Fratello',
                'type' => 'Web Development Cafe',
                'asset' => 'A05',
                'asset_label' => 'Foto produk Cafe Fratello belum tersedia',
                'dimensions' => '16:10 · min. 1200 px lebar',
            ],
            [
                'name' => 'SMK Jaya Berdikari',
                'type' => 'Web Development SMK',
                'asset' => 'A06',
                'asset_label' => 'Foto produk SMK Jaya Berdikari belum tersedia',
                'dimensions' => '16:10 · min. 1200 px lebar',
            ],
        ],
    ],

    'months' => [
        [
            'id' => 'juli',
            'label' => 'Juli',
            'order' => 1,
            'capacity' => 5,
            'activities' => [
                [
                    'title' => 'Pengenalan Lingkungan Kerja',
                    'description' => 'Mengenal lingkungan kerja, struktur kegiatan, serta sistem kerja selama pelaksanaan PKL.',
                ],
                [
                    'title' => 'Pembelajaran Laravel dan XAMPP',
                    'description' => 'Mempelajari dasar penggunaan Laravel dan XAMPP sebagai persiapan pengembangan website.',
                ],
                [
                    'title' => 'Koordinasi Kegiatan Promosi',
                    'description' => 'Mengikuti pembagian jadwal dan koordinasi untuk pembuatan materi promosi perusahaan.',
                ],
                [
                    'title' => 'Perancangan Flyer Promosi',
                    'description' => 'Menyusun konsep, layout, dan materi yang diperlukan untuk pembuatan flyer promosi.',
                ],
                [
                    'title' => 'Pembuatan Konten Promosi',
                    'description' => 'Membuat desain flyer dan video sebagai media promosi perusahaan.',
                ],
            ],
            'status' => 'available',
        ],
        [
            'id' => 'agustus',
            'label' => 'Agustus',
            'order' => 2,
            'capacity' => 5,
            'activities' => [
                [
                    'title' => 'Penyusunan Materi Promosi',
                    'description' => 'Menyiapkan materi dan konten untuk kebutuhan flyer promosi perusahaan.',
                ],
                [
                    'title' => 'Pembuatan Video Promosi',
                    'description' => 'Membuat dan mengembangkan video promosi sesuai kebutuhan perusahaan.',
                ],
                [
                    'title' => 'Riset Referensi Website',
                    'description' => 'Mencari referensi desain dan mengumpulkan ide untuk proyek website mandiri.',
                ],
                [
                    'title' => 'Perancangan UI Website',
                    'description' => 'Membuat rancangan antarmuka website menggunakan Figma berdasarkan hasil riset.',
                ],
                [
                    'title' => 'Penyempurnaan Desain UI',
                    'description' => 'Memperbaiki dan menambahkan elemen visual pada beberapa bagian desain website.',
                ],
            ],
            'status' => 'available',
        ],
        [
            'id' => 'september',
            'label' => 'September',
            'order' => 3,
            'capacity' => 5,
            'activities' => [
                [
                    'title' => 'Pengembangan Section Home',
                    'description' => 'Mengimplementasikan tampilan halaman Home menggunakan Laravel berdasarkan desain Figma.',
                ],
                [
                    'title' => 'Pengembangan Section About',
                    'description' => 'Melanjutkan implementasi frontend pada bagian Tentang Kami.',
                ],
                [
                    'title' => 'Penyusunan Proposal Bisnis',
                    'description' => 'Menyusun dan melakukan evaluasi terhadap dokumen proposal bisnis perusahaan.',
                ],
                [
                    'title' => 'Pengumpulan Database Hotel',
                    'description' => 'Mengumpulkan dan menyusun informasi hotel untuk mendukung program promosi perusahaan.',
                ],
                [
                    'title' => 'Koordinasi dan Monitoring Tim',
                    'description' => 'Mengikuti rapat koordinasi, pembagian tugas, serta pemantauan perkembangan pekerjaan tim.',
                ],
            ],
            'status' => 'available',
        ],
        [
            'id' => 'oktober',
            'label' => 'Oktober',
            'order' => 4,
            'capacity' => 5,
            'activities' => [
                [
                    'title' => 'Membuat Surat Bisnis',
                    'description' => 'Menyusun surat bisnis sesuai kebutuhan perusahaan dengan memperhatikan format dan bahasa formal.',
                ],
                [
                    'title' => 'Mengirim Surat Bisnis melalui Email',
                    'description' => 'Mengirim surat bisnis kepada pihak terkait melalui email sebagai bentuk komunikasi resmi perusahaan.',
                ],
                [
                    'title' => 'Memeriksa Balasan Surat Bisnis',
                    'description' => 'Memeriksa email masuk untuk mengetahui apakah surat bisnis yang telah dikirim mendapatkan tanggapan dari penerima.',
                ],
                [
                    'title' => 'Membuat Flyer untuk Setiap Divisi',
                    'description' => 'Merancang flyer sebagai media informasi dan promosi yang disesuaikan dengan kebutuhan masing-masing divisi.',
                ],
                [
                    'title' => 'Membuat Surat Undangan Lomba',
                    'description' => 'Menyusun surat undangan resmi untuk kegiatan lomba dengan mencantumkan informasi dan ketentuan yang diperlukan.',
                ],
            ],
            'status' => 'available',
        ],
        [
            'id' => 'november',
            'label' => 'November',
            'order' => 5,
            'capacity' => 5,
            'activities' => [
                [
                    'title' => 'Memperbaiki Surat Undangan Lomba',
                    'description' => 'Melakukan revisi pada surat undangan lomba untuk memperbaiki isi, format, dan kelengkapan informasi.',
                ],
                [
                    'title' => 'Membuat Database Berbasis Excel',
                    'description' => 'Menyusun database menggunakan Microsoft Excel untuk mengelola dan menyimpan informasi secara terstruktur.',
                ],
                [
                    'title' => 'Membuat Video Promosi Setiap Divisi',
                    'description' => 'Membuat video promosi yang memperkenalkan layanan dan kegiatan dari masing-masing divisi perusahaan.',
                ],
                [
                    'title' => 'Mencari Data Sekolah IT di Indonesia',
                    'description' => 'Melakukan pencarian dan pengumpulan informasi sekolah berbasis IT di berbagai wilayah Indonesia.',
                ],
                [
                    'title' => 'Menginput Data ke Website Perusahaan',
                    'description' => 'Memasukkan data sekolah yang telah dikumpulkan ke dalam website perusahaan agar informasi dapat ditampilkan dan diakses.',
                ],
            ],
            'status' => 'available',
        ],
        [
            'id' => 'desember',
            'label' => 'Desember',
            'order' => 6,
            'capacity' => 5,
            'activities' => [
                [
                    'title' => 'Membuat Website ICSoLT',
                    'description' => 'Mengembangkan website ICSoLT untuk mendukung penyampaian informasi dan kebutuhan kegiatan perusahaan.',
                ],
                [
                    'title' => 'Melakukan Revisi Website ICSoLT',
                    'description' => 'Memperbaiki tampilan, struktur, dan beberapa bagian website ICSoLT agar sesuai dengan kebutuhan yang telah ditentukan.',
                ],
                [
                    'title' => 'Membuat Flyer Promosi ICSoLT',
                    'description' => 'Merancang flyer sebagai media promosi untuk memperkenalkan kegiatan ICSoLT kepada calon peserta dan masyarakat.',
                ],
                [
                    'title' => 'Membuat Kop Surat ICSoLT',
                    'description' => 'Mendesain kop surat resmi yang digunakan untuk memenuhi kebutuhan administrasi dan korespondensi ICSoLT.',
                ],
                [
                    'title' => 'Membuat Sertifikat ICSoLT',
                    'description' => 'Merancang sertifikat sebagai dokumen penghargaan atau bukti partisipasi bagi pihak yang terlibat dalam kegiatan ICSoLT.',
                ],
            ],
            'status' => 'available',
        ],
    ],

    'tools' => [
        'lead' => 'Persiapan lingkungan pengembangan didukung oleh sejumlah tools yang dokumentasinya ditampilkan secara visual.',
        'slots' => [
            ['index' => 1, 'asset' => 'A07', 'name' => 'Visual Studio Code', 'note' => 'Mengunduh editor kode yang dipakai selama PKL.', 'dimensions' => '4:3 · min. 1200 px'],
            ['index' => 2, 'asset' => 'A07', 'name' => 'Visual Studio Code + GitHub Copilot', 'note' => 'Panduan awal editor dan bantuan penulisan kode.', 'dimensions' => '4:3 · min. 1200 px'],
            ['index' => 3, 'asset' => 'A07', 'name' => 'XAMPP', 'note' => 'Menjalankan Apache dan MySQL di komputer lokal.', 'dimensions' => '4:3 · min. 1200 px'],
            ['index' => 4, 'asset' => 'A07', 'name' => 'Composer', 'note' => 'Memasang dependensi PHP untuk proyek.', 'dimensions' => '4:3 · min. 1200 px'],
            ['index' => 5, 'asset' => 'A07', 'name' => 'Node.js', 'note' => 'Runtime JavaScript untuk kebutuhan aset frontend.', 'dimensions' => '4:3 · min. 1200 px'],
            ['index' => 6, 'asset' => 'A12', 'name' => 'Node.js (terminal)', 'note' => 'Memeriksa versi Node.js melalui terminal.', 'dimensions' => 'mengikuti aset asli'],
        ],
    ],

    'installation' => [
        'lead' => 'Proses instalasi Laravel memiliki sejumlah tahap yang didokumentasikan secara visual.',
        'steps' => [
            [
                'index' => 1,
                'asset' => 'A08',
                'title' => 'Menjalankan XAMPP',
                'description' => 'Membuka XAMPP Control Panel, kemudian mengaktifkan layanan Apache dan MySQL sebagai server lokal.',
            ],
            [
                'index' => 2,
                'asset' => 'A08',
                'title' => 'Membuka Visual Studio Code',
                'description' => 'Membuka Visual Studio Code dan memilih menu Terminal → New Terminal untuk menjalankan perintah.',
            ],
            [
                'index' => 3,
                'asset' => 'A08',
                'title' => 'Memeriksa Composer',
                'description' => 'Menjalankan perintah composer -V pada terminal untuk memastikan Composer telah terinstal dan dapat digunakan.',
            ],
            [
                'index' => 4,
                'asset' => 'A08',
                'title' => 'Membuat Proyek Laravel',
                'description' => 'Menentukan direktori proyek, kemudian menjalankan perintah composer create-project laravel/laravel nama-proyek.',
            ],
            [
                'index' => 5,
                'asset' => 'A08',
                'title' => 'Membuka Proyek Laravel',
                'description' => 'Membuka folder proyek Laravel yang telah dibuat melalui menu File → Open Folder di Visual Studio Code.',
            ],
            [
                'index' => 6,
                'asset' => 'A08',
                'title' => 'Menjalankan Laravel',
                'description' => 'Menjalankan php artisan serve, kemudian membuka alamat http://127.0.0.1:8000 melalui browser.',
            ],
        ],
    ],

    'uiux' => [
        'lead' => 'Perancangan UI/UX menjadi jembatan antara ide dan implementasi website.',
        'asset' => [
            'id' => 'A09',
            'label' => 'Gambar UI Figma belum tersedia',
            'dimensions' => '16:10 · min. 1920 px lebar',
        ],
        'characteristics' => [
            [
                'label' => 'Pendekatan',
                'value' => 'Modern Institutional Platform × Clean Corporate × Professional Editorial.',
            ],
            [
                'label' => 'Kesan',
                'value' => 'Profesional, modern, elegan, bersih, dan informatif.',
            ],
            [
                'label' => 'Warna',
                'value' => 'Putih dengan biru tua, biru medium, biru muda, dan abu-abu.',
            ],
            [
                'label' => 'Tipografi dan ikon',
                'value' => 'Sans-serif modern dengan hierarki jelas dengan ikon outline sederhana.',
            ],
            [
                'label' => 'Layout dan komponen',
                'value' => 'Menggunakan susunan grid dan card yang rapi, dengan navbar, tombol, card, kolom input, formulir, tab, label, serta sidebar yang memiliki tampilan konsisten.',
            ],
            [
                'label' => 'Bentuk dan interaksi',
                'value' => 'Menggunakan bentuk geometris dengan sudut membulat, garis tepi tipis, bayangan lembut, animasi transisi yang halus, serta efek hover yang mudah dipahami.',
            ],
        ],
    ],

    'implementation' => [
        'lead' => 'Implementasi website merupakan hasil penerapan proses dan desain yang telah dijelaskan.',
        'featured' => [
            'name' => 'Denpasar Institute',
            'asset' => 'A10',
            'label' => 'Screenshot utama belum tersedia',
            'dimensions' => '16:10 · min. 1600 px lebar',
        ],
        'screenshots' => [
            ['index' => 1, 'asset' => 'A10'],
            ['index' => 2, 'asset' => 'A10'],
            ['index' => 3, 'asset' => 'A10'],
        ],
    ],

    'learning' => [
        'lead' => 'PKL memberikan pembelajaran teknis sekaligus kemampuan bekerja dan beradaptasi.',
        'technical' => [
            'Mengenal dan mempersiapkan tools pengembangan.',
            'Memahami lingkungan pengembangan Laravel.',
            'Mempelajari tahapan instalasi dan konfigurasi.',
            'Memahami hubungan desain UI dengan implementasi website.',
            'Memahami proses pengembangan dan penyusunan proyek website.',
            'Menggunakan dokumentasi dalam proses kerja.',
        ],
        'nontechnical' => [
            'Melatih tanggung jawab menyelesaikan tugas.',
            'Beradaptasi dengan lingkungan kerja.',
            'Melatih komunikasi dan kerja sama.',
            'Mengembangkan kemampuan memecahkan masalah.',
            'Mengatur waktu dan menyelesaikan pekerjaan secara terstruktur.',
        ],
    ],

    'conclusion' => [
        'lead' => 'PKL memberikan manfaat nyata, dan terdapat harapan untuk perusahaan serta sekolah.',
        'points' => [
            'Penulis memperoleh banyak manfaat yang mungkin tidak diperoleh dalam pelajaran di sekolah.',
            'Di dunia kerja, penulis dituntut mandiri, sabar, dan bertanggung jawab dalam menyelesaikan tugas.',
            'Penulis berkesempatan menerapkan ilmu yang didapatkan di sekolah.',
        ],
        'suggestions' => [
            [
                'title' => 'Saran untuk perusahaan',
                'items' => [
                    'Perusahaan diharapkan terus memberikan bimbingan dan arahan kepada peserta PKL, khususnya dalam memahami lingkungan kerja dan menyelesaikan tugas.',
                    'Perusahaan diharapkan terus memberikan kesempatan kepada peserta PKL untuk mengembangkan keterampilan, menambah pengalaman, dan menerapkan ilmu dari sekolah.',
                ],
            ],
            [
                'title' => 'Saran untuk sekolah',
                'items' => [
                    'Sekolah diharapkan terus meningkatkan pembelajaran praktik yang sesuai dengan kebutuhan dunia kerja, khususnya teknologi informasi dan pengembangan perangkat lunak.',
                    'Sekolah diharapkan memberikan pembekalan yang lebih matang sebelum PKL.',
                    'Sekolah diharapkan menjalin komunikasi yang baik dengan perusahaan agar PKL berjalan lancar dan bermanfaat.',
                ],
            ],
        ],
    ],

    'closing' => [
        'message' => 'Terima kasih atas perhatian dan kesempatan yang telah diberikan.',
        'question' => 'Apakah ada pertanyaan atau hal yang ingin didiskusikan?',
        'invitation' => 'Saya dengan senang hati siap menerima pertanyaan, masukan, dan saran.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Registri aset gambar
    |--------------------------------------------------------------------------
    |
    | Path mengikuti PLAN.md Bagian 11 dan disesuaikan dengan berkas asli yang
    | tersedia di `public/images`. Komponen Blade hanya membaca registry ini
    | lalu memeriksa keberadaan file; bila file ada, gambar tampil, bila tidak,
    | placeholder tetap dipakai tanpa mengubah markup slide.
    |
    | Status per 14 Desember 2026: A01-A10 dan A12 tersedia, A11 masih
    | placeholder karena belum ada berkas foto kegiatan.
    |
    | Catatan kualitas: PNG asli disalin apa adanya pada Fase 6 (tanpa
    | re-encode). Fase 8 menambahkan turunan WebP untuk performa; PNG tetap
    | menjadi fallback dan sumber lightbox. Hanya company-logo.png yang
    | dipangkas ruang putihnya; bentuk dan warna logo tidak diubah.
    |
    */
    'assets' => [
        'A01' => [
            'label' => 'Logo sekolah',
            'alt' => 'Logo SMK TI Bali Global Denpasar',
            'path' => 'images/brand/logo-sekolah.png',
            'dimensions' => '300 × 300 px (asli)',
            'ratio' => '1 / 1',
            'fit' => 'contain',
            'width' => 300,
            'height' => 300,
            'source' => 'logo-sekolah.png',
            'status' => 'available',
        ],
        'A02' => [
            'label' => 'Logo perusahaan',
            'alt' => 'Logo PT. Indo Apps Solusindo',
            'path' => 'images/brand/company-logo.png',
            'dimensions' => '229 × 205 px (ruang putih dipangkas)',
            'ratio' => '1 / 1',
            'fit' => 'contain',
            'width' => 229,
            'height' => 205,
            'source' => 'company-logo.png',
            'status' => 'available',
        ],
        'A03' => [
            'label' => 'Struktur organisasi',
            'alt' => 'Bagan struktur organisasi PT. Indo Apps Solusindo',
            'caption' => 'Bagan struktur organisasi PT. Indo Apps Solusindo.',
            'path' => 'images/company/organization-structure.png',
            'dimensions' => '528 × 294 px (asli)',
            'ratio' => '16 / 9',
            'fit' => 'contain',
            'width' => 528,
            'height' => 294,
            'source' => 'organization-structure.png',
            'status' => 'available',
        ],
        'A04' => [
            'label' => 'Produk BUMDES Desa Paksebali',
            'alt' => 'Tampilan produk BUMDES Desa Paksebali Klungkung',
            'path' => 'images/company/products/bumdes-paksebali.png',
            'webp' => 'images/company/products/bumdes-paksebali.webp',
            'dimensions' => '390 × 543 px (asli, potret)',
            'ratio' => '5 / 7',
            'fit' => 'contain',
            'width' => 390,
            'height' => 543,
            'source' => 'bumdes-paksebali.png',
            'status' => 'available',
        ],
        'A05' => [
            'label' => 'Produk Cafe Fratello',
            'alt' => 'Tampilan website Cafe Fratello',
            'path' => 'images/company/products/cafe-fratello.png',
            'webp' => 'images/company/products/cafe-fratello.webp',
            'dimensions' => '433 × 605 px (asli, potret)',
            'ratio' => '5 / 7',
            'fit' => 'contain',
            'width' => 433,
            'height' => 605,
            'source' => 'cafe-fratello.png',
            'status' => 'available',
        ],
        'A06' => [
            'label' => 'Produk SMK Jaya Berdikari',
            'alt' => 'Tampilan website SMK Jaya Berdikari',
            'path' => 'images/company/products/smk-jaya-berdikari.png',
            'webp' => 'images/company/products/smk-jaya-berdikari.webp',
            'dimensions' => '431 × 605 px (asli, potret)',
            'ratio' => '5 / 7',
            'fit' => 'contain',
            'width' => 431,
            'height' => 605,
            'source' => 'smk-jaya-berdikari..png',
            'status' => 'available',
        ],
        'A07' => [
            'label' => 'Dokumentasi tools',
            'alt_template' => 'Dokumentasi tools pengembangan {index}',
            'alts' => [
                1 => 'Halaman unduh Visual Studio Code',
                2 => 'Visual Studio Code dengan panduan GitHub Copilot',
                3 => 'XAMPP Control Panel dengan Apache dan MySQL',
                4 => 'Halaman unduh Composer',
                5 => 'Halaman unduh Node.js',
            ],
            'path_template' => 'images/tools/tool-{index}.png',
            'webp_template' => 'images/tools/tool-{index}.webp',
            'dimensions' => '997-1210 px lebar (asli)',
            'ratio' => '4 / 3',
            'fit' => 'contain',
            'source' => 'foto-kegiatan-install-componen-pkl-01..05.png',
            'status' => 'available',
        ],
        'A08' => [
            'label' => 'Dokumentasi tahap instalasi',
            'alt_template' => 'Dokumentasi tahap instalasi Laravel {index}',
            'alts' => [
                1 => 'XAMPP Control Panel menjalankan Apache dan MySQL',
                2 => 'Perintah Composer di terminal',
                3 => 'Cuplikan perintah terminal instalasi Laravel',
                4 => 'Menyunting berkas proyek di Visual Studio Code',
                5 => 'Struktur proyek di Visual Studio Code',
                6 => 'Visual Studio Code dengan tema gelap',
            ],
            'path_template' => 'images/installation/step-{index}.png',
            'webp_template' => 'images/installation/step-{index}.webp',
            'dimensions' => '866 px lebar (asli)',
            'ratio' => '4 / 3',
            'fit' => 'contain',
            'source' => 'foto-kegiatan-install-laravel-pkl-01..06.png',
            'status' => 'available',
        ],
        'A09' => [
            'label' => 'Rancangan UI Figma',
            'alt' => 'Gambar rancangan UI pada Figma',
            'caption' => 'Rancangan antarmuka pada Figma.',
            'path' => 'images/design/figma-ui.png',
            'webp' => 'images/design/figma-ui.webp',
            'dimensions' => '866 × 1149 px (asli, potret)',
            'ratio' => '3 / 4',
            'fit' => 'contain',
            'width' => 866,
            'height' => 1149,
            'source' => 'Desain-Figma.png',
            'status' => 'available',
        ],
        'A10' => [
            'label' => 'Screenshot implementasi',
            'paths' => [
                1 => 'images/implementation/hero.png',
                2 => 'images/implementation/screenshot-01.png',
                3 => 'images/implementation/screenshot-02.png',
                4 => 'images/implementation/screenshot-03.png',
            ],
            'webps' => [
                1 => 'images/implementation/hero.webp',
                2 => 'images/implementation/screenshot-01.webp',
                3 => 'images/implementation/screenshot-02.webp',
                4 => 'images/implementation/screenshot-03.webp',
            ],
            'alts' => [
                1 => 'Screenshot utama website Denpasar Institute',
                2 => 'Screenshot bagian bidang riset website Denpasar Institute',
                3 => 'Screenshot bagian publikasi website Denpasar Institute',
                4 => 'Screenshot bagian berita website Denpasar Institute',
            ],
            'dimensions' => '856 × 487 px (asli)',
            'ratio' => '16 / 10',
            'fit' => 'contain',
            'source' => 'WEB-Project-01.png, -03.png, -05.png, -07.png',
            'status' => 'available',
        ],
        'A11' => [
            'label' => 'Foto kegiatan bulan ini belum tersedia',
            'alt_template' => 'Dokumentasi kegiatan PKL bulan {month} {index}',
            'path_template' => 'images/activities/{month}/{month}-{index}.png',
            'dimensions' => '4:3 atau 3:2 × min. 1200 px lebar',
            'ratio' => '4 / 3',
            'fit' => 'cover',
            'status' => 'missing',
        ],
        'A12' => [
            'label' => 'Referensi tambahan',
            'alt' => 'Verifikasi versi Node.js melalui terminal',
            'path' => 'images/tools/reference-01.png',
            'webp' => 'images/tools/reference-01.webp',
            'dimensions' => '472 × 299 px (asli)',
            'ratio' => '472 / 299',
            'fit' => 'contain',
            'width' => 472,
            'height' => 299,
            'source' => 'foto-kegiatan-install-componen-pkl-06.png',
            'status' => 'available',
        ],
    ],
];
