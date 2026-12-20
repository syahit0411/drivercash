<?php

return [
    'tutorial_steps' => [
        [
            'num' => '01',
            'title' => 'Catat Pendapatan Harian',
            'desc' => 'Buka menu Pendapatan lalu tekan Catat Pendapatan. Masukkan total penghasilan dan jumlah order Anda pada hari tersebut. Jika ada tambahan order di hari yang sama, sistem akan menambahkannya ke rekap tanggal tersebut tanpa duplikasi.',
            'route' => 'incomes.index',
            'cta' => 'Buka Menu Pendapatan',
        ],
        [
            'num' => '02',
            'title' => 'Catat Pengeluaran Operasional',
            'desc' => 'Setiap biaya bensin, makan, paket data, atau biaya aplikasi dicatat melalui menu Pengeluaran. Jika metode pembayaran menggunakan Saldo Aplikasi, saldo dompet aplikasi Anda akan terpotong otomatis.',
            'route' => 'expenses.index',
            'cta' => 'Buka Menu Pengeluaran',
        ],
        [
            'num' => '03',
            'title' => 'Kelola Saldo Aplikasi',
            'desc' => 'Gunakan tombol Isi Saldo saat melakukan top-up dan Catat Pemakaian untuk potongan saldo. Gunakan menu Transaksi Lainnya untuk Pengembalian Saldo (refund) atau Koreksi Saldo.',
            'route' => 'maxim-wallet.index',
            'cta' => 'Buka Saldo Aplikasi',
        ],
        [
            'num' => '04',
            'title' => 'Atur Alokasi Uang',
            'desc' => 'Sisihkan persentase pendapatan bulanan untuk pos Bensin, Tabungan, Dana Darurat, dan Kebutuhan Pribadi. Alokasi membantu Anda menjaga arus kas tetap sehat tanpa mencampur uang operasional dan tabungan.',
            'route' => 'allocations.index',
            'cta' => 'Atur Alokasi Uang',
        ],
        [
            'num' => '05',
            'title' => 'Pantau Laporan & Export CSV',
            'desc' => 'Buka menu Laporan untuk melihat performa harian, mingguan, atau bulanan lengkap dengan grafik perkembangan dan fitur Export CSV / Excel.',
            'route' => 'reports.index',
            'cta' => 'Lihat Laporan',
        ],
    ],

    'help_cards' => [
        [
            'title' => 'Selisih Saldo Aplikasi',
            'desc' => 'Jika saldo di DriverCash berbeda dengan saldo di aplikasi driver Anda, buka menu Saldo Aplikasi → Transaksi Lainnya → Koreksi Saldo untuk menyamakan saldonya secara instan.',
            'color' => 'emerald',
        ],
        [
            'title' => 'Instalasi Aplikasi (PWA)',
            'desc' => 'Anda dapat memasang DriverCash ke layar utama HP Android maupun Windows tanpa Play Store melalui tombol Install DriverCash di sidebar atau menu titik tiga Chrome.',
            'color' => 'blue',
        ],
        [
            'title' => 'Keamanan Akun & Kata Sandi',
            'desc' => 'Perbarui nama, email, atau kata sandi Anda kapan saja melalui halaman Pengaturan → Profil & Keamanan Akun.',
            'color' => 'amber',
        ],
        [
            'title' => 'Reset Pencatatan dari Nol',
            'desc' => 'Ingin memulai pembukuan periode baru dari nol? Gunakan opsi Bersihkan Riwayat Transaksi di halaman Pengaturan tanpa menghapus kategori maupun akun Anda.',
            'color' => 'rose',
        ],
    ],
    'help_more_title' => 'Masih butuh bantuan lebih lanjut?',
    'help_more_desc' => 'Lihat daftar pertanyaan umum atau baca panduan langkah demi langkah.',
    'help_open_faq' => 'Buka FAQ',
    'help_view_tutorial' => 'Lihat Tutorial',

    'faq_items' => [
        [
            'q' => 'Apakah DriverCash hanya untuk satu platform ojek online saja?',
            'a' => 'Tidak. DriverCash dirancang universal untuk semua pengemudi online — baik Maxim, Gojek, Grab, ShopeeFood, Lalamove, maupun platform pengiriman lainnya.',
        ],
        [
            'q' => 'Apakah isi saldo (top-up) dihitung sebagai pengeluaran operasional?',
            'a' => 'Tidak. Isi saldo adalah pemindahan uang ke dompet aplikasi dan tetap menjadi aset Anda. Pengeluaran operasional hanya dihitung saat saldo atau uang tunai benar-benar digunakan untuk biaya seperti bensin, makan, atau potongan komisi.',
        ],
        [
            'q' => 'Bagaimana jika saya mencatat pengeluaran menggunakan metode Saldo Aplikasi?',
            'a' => 'DriverCash secara otomatis memotong saldo dompet aplikasi Anda dan menghubungkan transaksi tersebut agar tidak terjadi perhitungan ganda.',
        ],
        [
            'q' => 'Apakah pilihan Light Mode, Dark Mode, dan Bahasa tersimpan otomatis?',
            'a' => 'Ya. Pengaturan tema disimpan di perangkat Anda menggunakan localStorage, dan pilihan bahasa disimpan di akun Anda serta cookie browser sehingga tetap aktif saat Anda membuka kembali aplikasi.',
        ],
        [
            'q' => 'Bagaimana cara mengunduh laporan keuangan saya?',
            'a' => 'Buka menu Laporan, pilih rentang tanggal yang diinginkan, lalu klik tombol Export CSV / Excel di bagian kanan atas untuk mengunduh laporan.',
        ],
    ],

    'terms_sections' => [
        [
            'title' => '1. Ruang Lingkup Layanan',
            'body' => 'DriverCash adalah aplikasi pencatatan dan manajemen keuangan pribadi yang dirancang untuk membantu pengemudi transportasi dan layanan online mengelola pendapatan, pengeluaran, saldo aplikasi, dan alokasi dana secara mandiri.',
        ],
        [
            'title' => '2. Tanggung Jawab Data Pengguna',
            'body' => 'Seluruh angka pendapatan, pengeluaran, dan saldo aplikasi dicatat secara manual oleh pengguna. Pengguna bertanggung jawab menjaga kerahasiaan kata sandi akun dan akurasi nominal yang dimasukkan.',
        ],
        [
            'title' => '3. Ketersediaan & Pembaruan',
            'body' => 'Kami berupaya menjaga aplikasi tetap aman, cepat, dan kompatibel pada perangkat mobile maupun desktop. Fitur dan tampilan dapat diperbarui sewaktu-waktu untuk meningkatkan pengalaman pengguna.',
        ],
        [
            'title' => '4. Independensi Platform',
            'body' => 'DriverCash merupakan platform pencatatan independen dan tidak berafiliasi langsung dengan penyedia layanan transportasi online tertentu (Maxim, Gojek, Grab, ShopeeFood, dll).',
        ],
    ],

    'privacy_sections' => [
        [
            'title' => '1. Data yang Kami Simpan',
            'body' => 'DriverCash hanya menyimpan informasi akun dasar (nama dan email) serta catatan keuangan yang Anda input secara sadar seperti pendapatan harian, pengeluaran operasional, transaksi saldo aplikasi, dan pos alokasi dana.',
        ],
        [
            'title' => '2. Isolasi & Keamanan Data',
            'body' => 'Kata sandi Anda di-hash menggunakan enkripsi standar Laravel. Seluruh query keuangan terisolasi per akun pengguna sehingga pengguna lain tidak dapat mengakses data keuangan Anda.',
        ],
        [
            'title' => '3. Cache Offline PWA & Penyimpanan Lokal',
            'body' => 'Service Worker PWA pada DriverCash hanya menyimpan aset statis (CSS, JS, ikon, dan halaman offline). Data keuangan pribadi dan halaman login tidak pernah disimpan dalam cache offline publik.',
        ],
        [
            'title' => '4. Kontrol Penuh Pengguna',
            'body' => 'Anda memiliki kendali penuh untuk mengubah, meng-export laporan ke CSV, membersihkan riwayat transaksi, atau menghapus akun Anda kapan saja melalui menu Pengaturan.',
        ],
    ],

    'about_description' => 'Sistem Pengelolaan Keuangan untuk Semua Driver Online — membantu pengemudi Maxim, Gojek, Grab, ShopeeFood, dan layanan transportasi lainnya memantau pendapatan bersih, biaya operasional, saldo aplikasi, serta alokasi tabungan secara akurat dan real-time.',
    'about_version_label' => 'Versi Aplikasi',
    'about_version_value' => 'v2.0 SaaS PWA',
    'about_lang_label' => 'Dukungan Bahasa',
    'about_lang_value' => '6 Bahasa Global',
    'about_theme_label' => 'Dukungan Tema',
    'about_theme_value' => 'Light & Dark Mode',

    'rating_question' => 'Bagaimana pengalaman Anda menggunakan DriverCash?',
    'rating_subtitle' => 'Pilih jumlah bintang dari 1 sampai 5',
    'rating_selected' => 'Pilihan Anda:',
    'rating_stars_unit' => 'Bintang',
    'rating_feedback_label' => 'Saran atau Masukan (Opsional)',
    'rating_feedback_placeholder' => 'Tulis fitur yang Anda sukai atau saran perbaikan untuk DriverCash...',
    'rating_submit' => 'Kirim Penilaian',
    'rating_success' => 'Terima kasih! Penilaian bintang :stars Anda sangat berarti bagi pengembangan DriverCash.',
];

