<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Helpdesk Poltek SSN - Terintegrasi SEO</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #1e3a8a;
            --secondary-blue: #3b82f6;
            --pink-accent: #ff758c;
        }

        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        
        .header-bg {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            padding: 60px 20px 90px;
            text-align: center;
        }

        .search-container { margin-top: -35px; padding: 0 15px; }
        
        .search-card {
            max-width: 800px;
            margin: 0 auto;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .btn-pink {
            background-color: var(--pink-accent);
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
        }

        .category-item {
            cursor: pointer;
            padding: 12px 20px;
            border-radius: 12px;
            color: #64748b;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 5px;
        }

        .category-item.active {
            background: #eff6ff;
            color: var(--primary-blue);
            font-weight: bold;
        }

        .accordion-item {
            border: 1px solid #e2e8f0;
            margin-bottom: 12px;
            border-radius: 12px !important;
            overflow: hidden;
        }
       #chat-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 350px;
        height: 450px;
        background: white;
        border-radius: 10px 10px 0 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        display: flex;
        flex-direction: column;
        font-family: Arial, sans-serif;
        z-index: 9999;
        transition: height 0.18s ease, width 0.18s ease;
    }

    /* Minimized state */
    #chat-container.minimized {
        height: 48px;
        width: 300px;
        overflow: hidden;
    }

    #chat-container.minimized #chat-box,
    #chat-container.minimized #chat-input-area {
        display: none !important;
    }

    #chat-header {
        background: #007bff; /* Warna biru sesuai gambar */
        color: white;
        padding: 10px 12px;
        border-radius: 10px 10px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    #chat-box {
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        background: #f9f9f9;
    }

    .message {
        margin-bottom: 10px;
        padding: 8px 12px;
        border-radius: 5px;
        max-width: 80%;
    }

    .bot { background: #e9ecef; align-self: flex-start; }
    .user { background: #007bff; color: white; align-self: flex-end; margin-left: auto; }

    #chat-input-area {
        display: flex;
        padding: 10px;
        border-top: 1px solid #ddd;
    }

    #user-input {
        flex: 1;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        outline: none;
    }

    #btn-kirim {
        background: #007bff;
        color: white;
        border: none;
        padding: 0 15px;
        margin-left: 5px;
        border-radius: 4px;
        cursor: pointer;
    }

    /* Toggle button style */
    #btn-toggle {
        background: transparent;
        border: none;
        color: white;
        font-size: 16px;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 4px;
    }

    #btn-toggle:hover { background: rgba(255,255,255,0.06); }
    </style>
</head>
<body>
<a href="https://helpdesk-ti.poltekssn.ac.id" target="_blank" class="fw-bold text-decoration-none" style="color: var(--secondary-blue);  class="header__logo">         Help Desk Unit TI                    </a>
<?php
// 1. DATA MASTER (PHP Array)
$faq_data = [
    'helpdesk' => [
        ['q' => 'Penjelasan : Helpdesk berfungsi untuk mengelola permohonan layanan dari stakeholder Poltek SSN.', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen dan TARUNA'],
        ['q' => 'Fitur apa saja yang ada pada layanan Helpdesk?', 'a' => 'Terdapat beberapa kategori layanan, yang sudah tersedia yaitu : Layanan antivirus, Master, Kapten, Besign, Lms, Form, Akun, Email, Koneksi Internet, Gratifikasi, laporan insiden, Zoom dan IP.'],
        ['q' => 'Dimana dapat mengakses layanan Helpdesk?', 'a' => 'Helpdesk hanya bisa di akses di jaringan lokal'],
        ['q' => 'Bagaimana prosedur mengajukan pertanyaan pada aplikasi helpdesk?', 'a' => 'Akses tautan helpdesk-ti, lalu buat tiket, pilih tiket sesuai pengajuan, isi formulir pertanyaan, kirim tiket, tunggu tanggapan akan di kirim melalui email'],
        ['q' => 'Berapa lama waktu yang dibutuhkan untuk menerima jawaban setelah permintaan dikirim?', 'a' => 'Permintaan melalui ticket akan di Jawab dalam waktu 2-10 menit dan akan di kirim ke email pengaju. permintaan/aduan/pertanyaan akan di jawab hanya pada waktu jam kerja.']    
    ],
    'video conference' => [
        ['q' => 'Penjelasan	: layanan video conference untuk kegiatan rapat, pembelajaran, dan webinar/workshop di poltekSSN', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen dan TARUNA'],
        ['q' => 'Bagaimana prosedur unit lain mengajukan permintaan pembuatan link Zoom kepada Unit TI?', 'a' => 'Unit lain bisa mengajukan permintaan link Zoom dengan mengirimkan permintaan melalui aplikasi helpdesk, Lalu buat ticket dan pilih layanan Zoom.'],
        ['q' => 'Berapa lama waktu yang dibutuhkan untuk menerima link Zoom setelah permintaan dikirim?', 'a' => 'Permintaan akan di proses dalam 5-10 menit kerja. Disarankan untuk mengajukan permintaan lebih awal sebelum tanggal rapat yang direncanakan dan permintaan link zoom hanya di layani pada waktu jam kerja'],
        ['q' => 'Kapan saya bisa meminta hasil rekaman Clouds.', 'a' => 'Rekaman Clouds dapat diminta ke bagian Unit TI melalui link helpDesk setelah selesai Zoom atau maksimal 1 bulan dari tanggal Zoom pada waktu jam kerja.'],
        ['q' => 'Mengapa perlu reservasi Zoom?', 'a' => 'Karena keterbatasan lisensi (1 akun) dan kapasitas (300 peserta/akun)'],
        ['q' => 'Bagaimana jika permintaan link Zoom bersifat mendesak?', 'a' => 'Jika permintaan mendesak, pastikan untuk mencantumkan bahwa rapat tersebut bersifat urgensi dalam permintaan Anda, dan hubungi unit TI segera untuk memastikan permintaan diproses lebih cepat.']
    ],
    'Master' => [
        ['q' => 'Penjelasan	: Sistem informasi akademik kemahasiswaan dan pengasuhan', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen dan TARUNA'],
        ['q' => 'Dimana dapat mengakses Master?', 'a' => 'Aplikasi Master hanya bisa di akses di jaringan lokal'],
        ['q' => 'Mengapa perlu akun Master?', 'a' => 'Untuk mengakses layanan akademik dan kemahasiswaan serta mempermudah pengelolaan proses administrasi akademik pengasuhan di PoltekSSN'],
        ['q' => 'Bagaimana cara mendapatkan akun Master?', 'a' => 'Untuk mendapatkan akun Master buat pengajuan Nota Dinas lalu kirim melalui email ke BAAK'],
        ['q' => 'Bagaimana jika lupa kata sandi dan akun Master?', 'a' => 'Silahkan hubungi tim Helpdesk TI di layanan link: helpdesk-ti'],
        ['q' => 'Bagaimana cara menggunakan Master?', 'a' => 'Dapat di akses <a href="https://drive.poltekssn.ac.id/s/s983b5skEsYzrma" target="_blank" class="fw-bold text-decoration-none" style="color: var(--secondary-blue);">Juknis Aplikasi Master</a>']
    ],
    'Kapten' => [ 
        ['q' => 'Penjelasan	: Sistem informasi pengelolaan persuratan dan tata naskah dinas', 'a' => 'Persyaratan	: Aplikasi Kapten dapat digunakan oleh Pegawai, Dosen dan staff yang Bersifat Rahasia'],
        ['q' => 'Siapa yang berhak menggunakan tanda tangan elektronik?', 'a' => 'Pejabat yang memiliki kewenangan sesuai dengan SK'],
        ['q' => 'Dimana dapat mengakses Kapten?', 'a' => 'Aplikasi Kapten hanya bisa di akses di jaringan lokal'],
        ['q' => 'Bagaimana cara mendapatkan akun Kapten?', 'a' => 'Untuk mendapatkan akun kapten buat pengajuan Nota Dinas lalu kirim melalui email ke Unit TI'],
        ['q' => 'Bagaimana jika lupa kata sandi dan akun Kapten?', 'a' => 'Silahkan hubungi tim Helpdesk TI di layanan link: helpdesk-ti']  
    ],
    'LMS' => [ 
        ['q' => 'Penjelasan	: Platform pembelajaran online untuk manajemen kelas, materi, dan ujian', 'a' => 'Persyaratan	: Aplikasi LMS dapat digunakan oleh Dosen/PTP/Taruna'],
        ['q' => 'Dimana dapat mengakses LMS?', 'a' => 'Aplikasi Lms bisa di akses di jaringan publik'],
        ['q' => 'Mengapa perlu akun Lms?', 'a' => 'Untuk mengakses layanan Lms di PoltekSSN'],
        ['q' => 'Bagaimana cara mendapatkan akun LMS?', 'a' => 'Untuk mendapatkan akun Lms buat pengajuan Nota Dinas lalu kirim melalui email ke BAAK'],
        ['q' => 'Bagaimana jika lupa kata sandi dan akun Lms?', 'a' => 'Silahkan hubungi tim Helpdesk TI di layanan link: helpdesk-ti'],
        ['q' => 'Bagaimana cara menggunakan aplikasi LMS?', 'a' => 'Dapat di akses <a href="https://drive.poltekssn.ac.id/s/EYZpdKANGdQT8dS" target="_blank" class="fw-bold text-decoration-none" style="color: var(--secondary-blue);"> Juknis LMS</a']
    ],
    'Cloud Storage' => [ 
        ['q' => 'Penjelasan	: Tempat penyimpanan semua file dan dokumen pengguna yang tersimpan secara daring (online)', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen'],
        ['q' => 'Dimana dapat mengakses cloud storage?', 'a' => 'Cloud storage bisa di akses di jaringan publik.'],
        ['q' => 'Mengapa perlu akun cloud storage?', 'a' => 'Untuk menyimpan file dan dokumen secara online yang dapat di akses kapan saja dan dimana saja melalui mengakses layanan drive di PoltekSSN.'],
        ['q' => 'Bagaimana cara mendapatkan akun cloud storage?', 'a' => 'Untuk mendapatkan akun cloud storage buat pengajuan Nota Dinas lalu kirim melalui email ke Unit TI.'],
        ['q' => 'Bagaimana jika lupa kata sandi dan akun cloud storage?', 'a' => 'Silahkan hubungi tim Helpdesk TI di layanan link: helpdesk-ti']
    ],
    'Email' => [ 
        ['q' => 'Penjelasan	: Layanan email resmi dengan domain @poltek untuk staff dan @student.poltek untuk mahasiswa', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen dan Taruna'],
        ['q' => 'Bagaimana cara mendapatkan Email ?', 'a' => 'Untuk mendapatkan akun email buat pengajuan Nota Dinas lalu kirim ke Unit TI.'],
        ['q' => 'Bagaimana jika lupa kata sandi dan akun Email?', 'a' => 'Silahkan hubungi tim Helpdesk TI di layanan link: helpdesk-ti'],
        ['q' => 'Apakah Email Dinas boleh digunakan untuk keperluan pribadi?', 'a' => 'Tidak. Email Dinas hanya boleh digunakan untuk komunikasi resmi terkait pekerjaan dan kedinasan. Penggunaan untuk keperluan pribadi dapat melanggar kebijakan poltekssn'],
        ['q' => 'Bagaimana cara mengamankan Email Dinas dari serangan phishing atau hacking?', 'a' => 'Gunakan password yang kuat dan ubah secara berkala. Jangan klik tautan atau lampiran mencurigakan dari email yang tidak dikenal.
                                                                                                        Aktifkan autentikasi dua faktor (2FA) jika tersedia.
                                                                                                        Laporkan email mencurigakan kepada administrator IT.'],
        ['q' => 'Apa yang harus dilakukan jika kapasitas penyimpanan email penuh?', 'a' => 'Hapus email lama atau tidak penting.Arsipkan email yang masih diperlukan. Jika masih penuh, hubungi administrator untuk permintaan penambahan kapasitas jika memungkinkan.'],
        ['q' => 'Bagaimana cara menghubungi dukungan teknis jika mengalami masalah dengan Email Dinas?', 'a' => 'Silakan hubungi Unit TI atau Helpdesk, telepon, atau sistem tiket layanan yang tersedia.']
    ],
    'VPN' => [ 
        ['q' => 'Penjelasan	: VPN (Virtual Private Network) Dinas adalah layanan yang memungkinkan pegawai mengakses jaringan internal poltekssn secara aman dari lokasi luar, seperti dari rumah atau saat perjalanan dinas. VPN mengenkripsi koneksi untuk melindungi data dari ancaman siber.', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen'],
        ['q' => 'Bagaimana cara mengatasi masalah koneksi VPN yang sering terputus?', 'a' => 'Periksa koneksi internet Anda untuk memastikan stabilitas. Pastikan username dan password VPN yang dimasukkan benar. Coba restart perangkat dan aplikasi VPN.Hubungi Unit TI jika masalah berlanjut.'],
        ['q' => 'Apakah semua pegawai dapat menggunakan VPN Dinas?', 'a' => 'Tidak. Hanya pegawai yang memiliki izin dari unit kerja yang dapat menggunakan VPN, terutama mereka yang memerlukan akses ke sistem internal dari luar jaringan kantor.'],
        ['q' => 'Apakah saya bisa menggunakan VPN Dinas di jaringan Wi-Fi publik?', 'a' => 'Ya, tetapi disarankan untuk tetap berhati-hati. VPN akan mengenkripsi data Anda, tetapi gunakan jaringan yang terpercaya dan hindari Wi-Fi publik yang tidak aman.'],   
        ['q' => 'Bagaimana cara menghubungi dukungan teknis jika mengalami masalah dengan VPN Dinas?', 'a' => 'Silakan hubungi Unit TI atau Helpdesk PoltekSSN melalui email, telepon, atau sistem tiket layanan yang tersedia.'],
        ['q' => 'Bagaimana cara mendapatkan akses VPN Dinas?', 'a' => 'Untuk mendapatkan akun vpn buat pengajuan Nota Dinas lalu kirim ke Unit TI, panduan konfigurasi VPN dapat di akses di  <a href="https://drive.poltekssn.ac.id/s/JMYqTXbjZsaWR5C" target="_blank" class="fw-bold text-decoration-none" style="color: var(--secondary-blue);"> link berikut</a>']
    ],    
    'Anti Virus' => [ 
        ['q' => 'Penjelasan	: Perangkat lunak keamanan yang disediakan oleh BSSN untuk melindungi komputer dan jaringan dari virus, malware, ransomware, dan ancaman siber lainnya.', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen dan Taruna'],
        ['q' => 'Bagaimana cara mendapatkan Antivirus PoltekSSN?', 'a' => 'Hubungi Unit TI atau Helpdesk untuk mengajukan permohonan.
                                                                            Unit TI akan memberikan installer atau menginstalnya langsung di perangkat Anda.
                                                                            Panduan instalasi antivirus dapat di akses di link berikut <a href="https://drive.poltekssn.ac.id/s/XFYCFLXzM8TH4Kp" target="_blank" class="fw-bold text-decoration-none" style="color: var(--secondary-blue);"> Juknis Antivirus </a>'],
        ['q' => 'Apa yang harus dilakukan jika Antivirus PoltekSSN mendeteksi ancaman?', 'a' => 'Jangan membuka atau menjalankan file yang terdeteksi sebagai berbahaya.
                                                                                                    Ikuti instruksi antivirus untuk mengkarantina atau menghapus file berbahaya.
                                                                                                    Jika ragu, segera hubungi Unit TI untuk mendapatkan bantuan lebih lanjut.'],
        ['q' => 'Apakah Antivirus PoltekSSN bisa digunakan di perangkat pribadi?', 'a' => 'perangkat pribadi yang digunakan untuk bekerja, tetapi harus mendapatkan izin dari Unit TI.'],
        ['q' => 'Apakah saya boleh menginstal antivirus lain selain Antivirus PoltekSSN?', 'a' => 'Tidak disarankan. Menggunakan lebih dari satu antivirus dalam satu perangkat dapat menyebabkan konflik sistem dan menurunkan performa komputer.']
    ],
    'Network' => [ 
        ['q' => 'Penjelasan	: Infrastruktur IT yang mencakup koneksi internet, Wifi, dan VPN yang digunakan untuk mendukung komunikasi dan operasional pegawai, dosen dan taruna dilingkungan poltekSSN.', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen dan Taruna.'],
        ['q' => 'Siapa saja yang dapat menggunakan jaringan PoltekSSN?', 'a' => 'Hanya Pegawai, Taruna dan Tamu  yang memiliki izin resmi dari PoltekSSN yang dapat mengakses jaringan, baik melalui koneksi kabel (LAN), Wi-Fi, atau VPN.'],
        ['q' => 'Bagaimana cara mengakses jaringan Wi-Fi PoltekSSN?', 'a' => 'Untuk Tamu menggunakan SSID Public, Untuk Pegawai dan Taruna menggunakan SSID POLTEKSSN.AC.ID masukan username dan password SSO Poltekssn '],
        ['q' => 'Apakah ada batasan dalam penggunaan jaringan PoltekSSN?', 'a' => 'Tidak mengakses situs atau layanan yang tidak terkait dengan pekerjaan. Tidak mengunduh atau mengunggah file besar yang tidak berhubungan dengan tugas.Tidak menggunakan jaringan untuk aktivitas ilegal atau mencurigakan.'],
        ['q' => 'Bagaimana cara mengakses jaringan internal PoltekSSN dari luar kantor?', 'a' => 'Gunakan VPN (Virtual Private Network) yang disediakan oleh Unit Ti. Pegawai harus mengajukan permohonan akses ke Unit TI dan mengikuti panduan konfigurasi VPN.'],
        ['q' => 'Apa yang harus dilakukan jika jaringan Wi-Fi lambat atau tidak bisa diakses?', 'a' => 'Coba putuskan dan sambungkan kembali ke jaringan Wi-Fi.Pastikan perangkat berada dalam jangkauan sinyal yang baik.Jika masih bermasalah, hubungi Unit TI untuk pengecekan lebih lanjut.']
    ],
    'Single Sign-On (SSO)' => [ 
        ['q' => 'Penjelasan	: sistem autentikasi yang memungkinkan pegawai untuk mengakses berbagai aplikasi PoltekSSN menggunakan satu akun dan password tanpa perlu login berulang kali di setiap aplikasi.', 'a' => 'Persyaratan	: Diperuntukkan bagi pegawai PSSN, Dosen dan Taruna'],
        ['q' => 'Apa manfaat menggunakan SSO?', 'a' => 'Mempermudah akses ke berbagai aplikasi tanpa perlu mengingat banyak username dan password.Meningkatkan keamanan dengan autentikasi terpusat.Mengurangi risiko lupa password dan kebutuhan reset akun berulang kali.'],
        ['q' => 'Bagaimana cara mendapatkan akun SSO PoltekSSN?', 'a' => 'Akun SSO diberikan oleh Unit TI kepada pegawai yang memiliki akses ke sistem dan aplikasi PoltekSSN. Jika belum memiliki akun, silakan mengajukan permohonan ke Unit TI.'],
        ['q' => 'Bagaimana cara login menggunakan SSO?', 'a' => 'Buka halaman login aplikasi PoltekSSN.Pilih opsi "Login dengan SSO". Masukkan username dan password SSO yang diberikan. Jika diminta, selesaikan proses autentikasi tambahan seperti kode OTP atau verifikasi dua langkah (2FA).'],
        ['q' => 'Apa yang harus dilakukan jika lupa password SSO?', 'a' => 'Gunakan fitur "Lupa Password" di halaman login SSO. Masukkan email resmi PoltekSSN atau username untuk mendapatkan tautan reset password. Jika masih mengalami kendala, hubungi Unit TI untuk bantuan reset akun.'],
        ['q' => 'Apakah akun SSO bisa digunakan di semua aplikasi PoltekSSN?', 'a' => 'Belum terakomodir semuanya, SSO digunakan sementara untuk aplikasi utama seperti email staff dan taruna, drive, dan LMS. Namun, beberapa aplikasi mungkin masih memerlukan login terpisah.'],
        ['q' => 'Bagaimana jika akun SSO saya terkunci atau tidak bisa digunakan?', 'a' => 'Pastikan Anda memasukkan username dan password dengan benar. Tunggu beberapa menit dan coba login kembali. Jika masih terkunci, hubungi Unit TI untuk reset akun atau pembukaan blokir.'],
        ['q' => 'Apakah saya bisa mengganti password SSO sendiri?', 'a' => 'Ya, SSO memungkinkan pengguna untuk mengubah password melalui pengaturan akun atau melalui portal SSO PoltekSSN.'],
        ['q' => 'Bagaimana cara menghubungi dukungan teknis jika mengalami masalah dengan SSO?', 'a' => 'Silakan hubungi Unit TI atau Helpdesk melalui email, telepon, atau sistem tiket layanan yang tersedia.']
    ]
];
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    <?php 
    $schema_items = [];
    foreach($faq_data as $cat => $questions) {
        foreach($questions as $item) {
            $schema_items[] = '{
              "@type": "Question",
              "name": "'.addslashes($item['q']).'",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "'.addslashes($item['a']).'"
              }
            }';
        }
    }
    echo implode(',', $schema_items);
    ?>
  ]
}
</script>

<script>
function kirimPesan() {
    let input = document.getElementById("user-input");
    let message = input.value.trim();
    if (message === "") return;

    // Tambah pesan user ke chat box
    tampilkanPesan(message, 'user');
    input.value = "";

    // Kirim ke PHP
    fetch('get_response.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: message })
    })
    .then(res => res.json())
    .then(data => {
        tampilkanPesan(data.reply, 'bot');
    })
    .catch(err => {
        console.error("Error:", err);
        tampilkanPesan("Gagal terhubung ke server bot.", 'bot');
    });
}

function tampilkanPesan(text, sender) {
    let chatBox = document.getElementById("chat-box");
    let msgDiv = document.createElement("div");
    msgDiv.className = "message " + sender;
    // Jika pesan dari bot berisi HTML (tautan / list), tampilkan sebagai HTML
    if (sender === 'bot') {
        msgDiv.innerHTML = text;
    } else {
        msgDiv.innerText = text;
    }
    chatBox.appendChild(msgDiv);
    chatBox.scrollTop = chatBox.scrollHeight; // Auto scroll ke bawah
}

function handleKeyPress(e) {
    if (e.key === 'Enter') kirimPesan();
}

function toggleChat() {
    const container = document.getElementById('chat-container');
    const chat = document.getElementById('chat-box');
    const input = document.getElementById('chat-input-area');
    const btn = document.getElementById('btn-toggle');

    container.classList.toggle('minimized');
    const minimized = container.classList.contains('minimized');

    if (minimized) {
        chat.style.display = 'none';
        input.style.display = 'none';
        if (btn) btn.innerText = '▴';
    } else {
        chat.style.display = 'block';
        input.style.display = 'flex';
        if (btn) btn.innerText = '▾';
    }
}
</script>

<div class="header-bg">
    <div class="container">
        <p class="small text-uppercase mb-2" style="letter-spacing: 2px;">F.A.Q</p>
        <h1 class="fw-bold">Frequently Asked Questions</h1>
    </div>
</div>

<div class="container search-container">
    <div class="card search-card p-2">
        <form id="searchForm" onsubmit="return false;">
            <div class="input-group">
                <input type="text" id="searchInput" class="form-control border-0 px-4" placeholder="Cari pertanyaan FAQ...">
                <button type="button" class="btn btn-pink">Cari Sekarang</button>
            </div>
        </form>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4">Kategori</h5>
                <div id="category-list">
                    <?php $first = true; foreach($faq_data as $key => $val): ?>
                        <div class="category-item <?= $first ? 'active' : '' ?>" data-kat="<?= $key ?>">
                            <?= ucfirst($key) ?>
                        </div>
                    <?php $first = false; endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h4 class="fw-bold mb-4" id="cat-title">FAQ</h4>
                <div class="accordion accordion-flush" id="faqAccordion">
                    </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const faqs = <?php echo json_encode($faq_data); ?>;

    function renderFAQ(kat) {
        let html = '';
        faqs[kat].forEach((item, i) => {
            html += `
                <div class="accordion-item shadow-sm">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f-${i}">
                            ${item.q}
                        </button>
                    </h2>
                    <div id="f-${i}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">${item.a}</div>
                    </div>
                </div>`;
        });
        $('#faqAccordion').html(html);
        $('#cat-title').text('Kategori: ' + kat.toUpperCase());
    }

    $(document).ready(function() {
        renderFAQ('helpdesk');

        // Ganti Kategori
        $('.category-item').on('click', function() {
            $('.category-item').removeClass('active');
            $(this).addClass('active');
            renderFAQ($(this).data('kat'));
        });

        // Fitur Pencarian SEO & UX
        $('#searchInput').on('keyup', function() {
            let val = $(this).val().toLowerCase();
            $('.accordion-item').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1)
            });
        });
    });
</script>
<div id="chat-container">
    <div id="chat-header">
        <span>Chat Bot FAQ</span>
        <div id="chat-controls">
            <span class="badge">FAQ</span>
            <button id="btn-toggle" onclick="toggleChat()" title="Minimize">▾</button>
        </div>
    </div>
    <div id="chat-box">
        <div class="message bot">Halo! Ada yang bisa saya bantu terkait layanan IT?</div>
    </div>
    <div id="chat-input-area">
        <input type="text" id="user-input" placeholder="Tanya sesuatu..." onkeypress="handleKeyPress(event)">
        <button id="btn-kirim" onclick="kirimPesan()">Kirim</button>
    </div>
</div>
</body>
</html>