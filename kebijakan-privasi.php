<?php
$page_title = 'Kebijakan Privasi';
$use_print_soal_css = true;
$body_class = 'front-page';

include __DIR__ . '/includes/header.php';
?>
<div class="row">
    <div class="col-12 col-lg-10 mx-auto">
        <div class="home-hero mb-3">
            <div class="text-uppercase small text-muted mb-1">Kebijakan</div>
            <h1 class="h4 mb-2">Kebijakan Privasi</h1>
            <p class="text-muted mb-0">Ringkasan data yang diproses, tujuan penggunaannya, dan pilihan yang Anda miliki.</p>
        </div>

        <div class="card post-detail">
            <div class="card-body">
                <p class="text-muted">Kebijakan ini menjelaskan bagaimana situs ini memproses data saat Anda mengakses halaman publik, saat siswa menggunakan portal siswa, maupun saat admin mengelola konten.</p>

                <h2 class="h6">Data yang diproses</h2>
                <ul class="text-muted">
                    <li><span class="fw-semibold">Data teknis</span>: alamat IP, jenis perangkat/browser, halaman yang diakses, waktu akses, dan informasi diagnostik ketika terjadi error.</li>
                    <li><span class="fw-semibold">Akun admin</span>: username dan data yang diperlukan untuk autentikasi (password disimpan sebagai hash).</li>
                    <li><span class="fw-semibold">Akun siswa</span>: nama, NISN dan/atau username, kelas/rombel, serta data yang diperlukan untuk autentikasi (password disimpan sebagai hash). Akun siswa dibuat dan dikelola oleh guru/admin untuk keperluan pembelajaran.</li>
                    <li><span class="fw-semibold">Data pembelajaran siswa</span>: jawaban dan nilai tugas serta ujian daring, riwayat hasil evaluasi, dan skor permainan matematika.</li>
                    <li><span class="fw-semibold">Data absensi</span>: catatan kehadiran siswa, termasuk foto atau berkas bukti kehadiran yang diunggah siswa bila fitur tersebut digunakan, serta permintaan perubahan absensi.</li>
                    <li><span class="fw-semibold">Konten</span>: posting, paket, materi, dan bank soal yang dikelola melalui area admin.</li>
                    <li><span class="fw-semibold">Session/cookie</span>: untuk menjaga status login admin dan siswa serta kebutuhan teknis lainnya.</li>
                </ul>

                <h2 class="h6">Tujuan penggunaan</h2>
                <ul class="text-muted">
                    <li>Menjalankan fungsi situs (login admin dan siswa, pengelolaan konten, dan penyajian konten publik).</li>
                    <li>Menyelenggarakan pembelajaran: pemberian tugas dan ujian, penilaian, pencatatan absensi, dan pemantauan hasil belajar oleh guru.</li>
                    <li>Keamanan dan pencegahan penyalahgunaan, termasuk menjaga integritas ujian daring.</li>
                    <li>Pemeliharaan dan perbaikan (misalnya analisis error untuk meningkatkan stabilitas).</li>
                </ul>
                <p class="text-muted">Data siswa hanya digunakan untuk keperluan pembelajaran di atas. Kami tidak menjual data pribadi siswa maupun pengunjung kepada pihak mana pun.</p>

                <h2 class="h6">Iklan dan Google AdSense</h2>
                <p class="text-muted">Halaman publik situs ini dapat menampilkan iklan dari jaringan pihak ketiga, termasuk Google AdSense. Penyedia iklan seperti Google menggunakan cookie dan/atau teknologi serupa untuk menayangkan iklan yang relevan, mengukur performa iklan, dan mencegah penyalahgunaan (misalnya klik tidak valid).</p>
                <p class="text-muted">Google dapat menggunakan cookie iklan dan identifier lain untuk menayangkan iklan yang dipersonalisasi berdasarkan kunjungan Anda ke situs ini dan situs lain. Anda dapat mengatur preferensi iklan Google atau menonaktifkan iklan yang dipersonalisasi melalui halaman <a href="https://adssettings.google.com" target="_blank" rel="noopener noreferrer">Setelan Iklan Google</a> dan membaca kebijakan privasi Google di <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">policies.google.com/privacy</a>.</p>

                <h2 class="h6">Komentar</h2>
                <p class="text-muted">Jika fitur komentar aktif pada halaman tertentu, komentar disimpan di database situs ini. Admin dapat melakukan moderasi (misalnya menyembunyikan/menghapus komentar) untuk mencegah spam dan menjaga kenyamanan pembelajaran.</p>

                <h2 class="h6">Cookie</h2>
                <p class="text-muted">Situs ini menggunakan cookie sesi untuk fungsi teknis (misalnya menjaga status login admin dan siswa, perlindungan CSRF, serta captcha lokal). Pihak ketiga seperti Google AdSense juga dapat menempatkan cookie atau teknologi pelacakan serupa untuk keperluan analitik dan penayangan iklan.</p>
                <p class="text-muted">Anda dapat mengatur browser untuk menolak sebagian atau seluruh cookie. Namun, jika cookie tertentu dinonaktifkan, beberapa bagian situs (misalnya login, komentar, atau penayangan iklan yang relevan) mungkin tidak berfungsi secara optimal.</p>

                <h2 class="h6">Penyimpanan & keamanan</h2>
                <p class="text-muted">Kami menerapkan langkah keamanan yang wajar, termasuk penyimpanan password admin dan siswa dalam bentuk hash, pembatasan akses melalui autentikasi, serta pencadangan berkala. Data nilai, absensi, dan berkas unggahan siswa hanya dapat diakses oleh siswa yang bersangkutan dan guru/admin. Namun, tidak ada metode transmisi/penyimpanan data yang sepenuhnya bebas risiko.</p>

                <h2 class="h6">Retensi</h2>
                <p class="text-muted">Data akun dan pembelajaran siswa disimpan selama siswa masih aktif belajar. Setelah siswa lulus atau tidak lagi menggunakan portal, akun beserta data nilai, absensi, dan berkas unggahannya dapat dihapus dari sistem. Data lain disimpan selama diperlukan untuk operasional situs, keamanan, dan pemeliharaan. Log teknis dapat disimpan untuk periode tertentu dan dihapus secara berkala sesuai kebutuhan.</p>

                <h2 class="h6">Hak & pertanyaan</h2>
                <p class="text-muted">Siswa dan orang tua/wali dapat meminta akses, koreksi, atau penghapusan data pribadi siswa melalui guru/admin. Jika Anda memiliki pertanyaan terkait privasi atau ingin mengajukan permintaan tertentu (misalnya koreksi konten), silakan hubungi admin melalui halaman Kontak.</p>

                <h2 class="h6">Perubahan kebijakan</h2>
                <p class="text-muted mb-0">Kebijakan ini dapat diperbarui dari waktu ke waktu mengikuti kebutuhan operasional. Versi terbaru akan ditampilkan di halaman ini.</p>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>