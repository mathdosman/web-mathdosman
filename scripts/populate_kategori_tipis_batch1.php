<?php
/**
 * scripts/populate_kategori_tipis_batch1.php
 * Mengisi kategori tipis prioritas ujian (Tahap 3.1 Rencana Perbaikan MathDosman):
 * - Trigonometri: 3 modul baru (Sudut Berelasi, Luas Segitiga, Jumlah/Selisih & Sudut Rangkap)
 * - Statistika & Peluang: 2 modul baru (Statistika Data Berkelompok, Kaidah Pencacahan & Peluang Bersyarat)
 * - Logika Matematika: 1 modul inti baru (Pernyataan, Tabel Kebenaran, Ekuivalensi, & Penarikan Kesimpulan)
 * Total: 6 materi lengkap + 6 paket soal terhubung + 48 butir soal & pembahasan ber-LaTeX.
 * Idempoten berdasarkan slug materi & kode paket.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require_once __DIR__ . '/../config/db.php';

$modules = [
    // =========================================================================
    // 1. TRIGONOMETRI [14] ORDER 2: SUDUT BERELASI & ELEVASI/DEPRESI
    // =========================================================================
    [
        'category_id' => 14,
        'order'       => 2,
        'materi'      => 'Trigonometri',
        'submateri'   => 'Perbandingan Trigonometri Dasar',
        'slug'        => 'trigonometri-sudut-berelasi-elevasi-depresi',
        'title'       => 'Sudut Berelasi 4 Kuadran & Aplikasi Sudut Elevasi-Depresi',
        'reading_time'=> 8,
        'excerpt'     => 'Kuasai tanda nilai sin, cos, tan di empat kuadran, rumus sudut berelasi cepat, sudut negatif, serta penerapan sudut elevasi dan depresi dalam pengukuran tinggi dan jarak.',
        'pkg_code'    => 'TRIG-BERELASI-02',
        'pkg_name'    => 'Latihan Sudut Berelasi & Aplikasi Elevasi-Depresi',
        'pkg_desc'    => '8 soal pilihan ganda bertahap tentang sudut berelasi di 4 kuadran, sudut negatif, dan aplikasi sudut elevasi/depresi lengkap dengan pembahasan.',
        'html'        => <<<'HTML'
<h2>1. Tanda Nilai Trigonometri di Empat Kuadran</h2>
<p>Bidang koordinat Cartesius terbagi menjadi empat kuadran berlawanan arah jarum jam. Untuk mengingat perbandingan trigonometri mana yang bernilai <strong>positif</strong> di tiap kuadran, gunakan jembatan keledai <strong>ASTC</strong> (<em>All – Sin – Tan – Cos</em>):</p>
<div class="table-responsive my-3">
<table class="table table-bordered table-sm text-center align-middle">
  <thead class="table-light">
    <tr><th>Kuadran</th><th>Rentang Sudut</th><th>Bernilai Positif</th><th>Bernilai Negatif</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>I</strong></td><td>\(0^\circ < \theta < 90^\circ\)</td><td>Semua (\(\sin, \cos, \tan\))</td><td>Tidak ada</td></tr>
    <tr><td><strong>II</strong></td><td>\(90^\circ < \theta < 180^\circ\)</td><td>\(\sin\theta, \csc\theta\)</td><td>\(\cos, \tan, \sec, \cot\)</td></tr>
    <tr><td><strong>III</strong></td><td>\(180^\circ < \theta < 270^\circ\)</td><td>\(\tan\theta, \cot\theta\)</td><td>\(\sin, \cos, \csc, \sec\)</td></tr>
    <tr><td><strong>IV</strong></td><td>\(270^\circ < \theta < 360^\circ\)</td><td>\(\cos\theta, \sec\theta\)</td><td>\(\sin, \tan, \csc, \cot\)</td></tr>
  </tbody>
</table>
</div>

<div class="alert alert-info rounded-3">
  <strong>Ingat!</strong> Cara paling aman menentukan sudut berelasi adalah memakai patokan <strong>sumbu horizontal</strong> (\(180^\circ \pm \alpha\) atau \(360^\circ - \alpha\)) karena <strong>fungsi tidak berubah</strong> (\(\sin\) tetap \(\sin\), \(\cos\) tetap \(\cos\), \(\tan\) tetap \(\tan\)). Anda cukup menyesuaikan tanda positif/negatif sesuai kuadran sudut asalnya.
</div>

<h2>2. Ringkasan Rumus Sudut Berelasi &amp; Sudut Negatif</h2>
<ul>
  <li><strong>Kuadran II (\(180^\circ - \alpha\)):</strong> \(\sin(180^\circ-\alpha)=\sin\alpha\), \(\cos(180^\circ-\alpha)=-\cos\alpha\), \(\tan(180^\circ-\alpha)=-\tan\alpha\).</li>
  <li><strong>Kuadran III (\(180^\circ + \alpha\)):</strong> \(\sin(180^\circ+\alpha)=-\sin\alpha\), \(\cos(180^\circ+\alpha)=-\cos\alpha\), \(\tan(180^\circ+\alpha)=\tan\alpha\).</li>
  <li><strong>Kuadran IV (\(360^\circ - \alpha\)):</strong> \(\sin(360^\circ-\alpha)=-\sin\alpha\), \(\cos(360^\circ-\alpha)=\cos\alpha\), \(\tan(360^\circ-\alpha)=-\tan\alpha\).</li>
  <li><strong>Sudut Negatif (\(-\alpha\)):</strong> \(\sin(-\alpha)=-\sin\alpha\), \(\cos(-\alpha)=\cos\alpha\), \(\tan(-\alpha)=-\tan\alpha\).</li>
  <li><strong>Sudut Lebih dari \(360^\circ\):</strong> Kurangi kelipatan \(360^\circ\), misalnya \(750^\circ = 2\times 360^\circ + 30^\circ\).</li>
</ul>

<h2>3. Sudut Elevasi dan Sudut Depresi</h2>
<p><strong>Sudut elevasi</strong> adalah sudut yang dibentuk antara garis pandang mendatar (horizontal) dengan garis pandang ke arah <em>atas</em> menuju puncak objek. Sebaliknya, <strong>sudut depresi</strong> adalah sudut antara garis horizontal dengan garis pandang ke arah <em>bawah</em>. Jika tinggi mata pengamat \(t_0\) dan jarak horizontal ke kaki menara \(d\), maka tinggi menara adalah:</p>
\[
H = t_0 + d \cdot \tan\theta
\]

<h3>Contoh Terapan</h3>
<p>Seorang siswa dengan tinggi mata \(1{,}6\text{ m}\) berdiri \(20\text{ m}\) dari tiang bendera dan melihat puncaknya dengan sudut elevasi \(45^\circ\). Berapa tinggi tiang bendera tersebut?</p>
<p><strong>Penyelesaian:</strong> \(H = 1{,}6 + 20\tan 45^\circ = 1{,}6 + 20(1) = 21{,}6\text{ m}\).</p>
HTML,
        'questions' => [
            [
                'q' => 'Nilai dari \(\sin 150^\circ + \cos 240^\circ\) adalah ....',
                'opts' => ['\(0\)', '\(1\)', '\(\frac{1}{2}\)', '\(-\frac{1}{2}\)', '\(\frac{1}{2}\sqrt{3}\)'],
                'ans' => 'pilihan_1',
                'sol' => '\(\sin 150^\circ = \sin(180^\circ - 30^\circ) = \sin 30^\circ = \frac{1}{2}\).<br>\(\cos 240^\circ = \cos(180^\circ + 60^\circ) = -\cos 60^\circ = -\frac{1}{2}\).<br>Jumlahnya: \(\frac{1}{2} + \left(-\frac{1}{2}\right) = 0\).'
            ],
            [
                'q' => 'Nilai eksak dari \(\tan 315^\circ - \cos 120^\circ\) adalah ....',
                'opts' => ['\(-\frac{3}{2}\)', '\(-\frac{1}{2}\)', '\(\frac{1}{2}\)', '\(\frac{3}{2}\)', '\(-1\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(\tan 315^\circ = \tan(360^\circ - 45^\circ) = -\tan 45^\circ = -1\).<br>\(\cos 120^\circ = -\cos 60^\circ = -\frac{1}{2}\).<br>Maka \(-1 - \left(-\frac{1}{2}\right) = -\frac{1}{2}\).'
            ],
            [
                'q' => 'Diketahui \(\sin\alpha = \frac{3}{5}\) dengan \(\alpha\) berada di Kuadran II. Nilai \(\cos\alpha\) adalah ....',
                'opts' => ['\(\frac{4}{5}\)', '\(-\frac{4}{5}\)', '\(-\frac{3}{4}\)', '\(\frac{3}{4}\)', '\(-\frac{5}{4}\)'],
                'ans' => 'pilihan_2',
                'sol' => 'Dengan Pythagoras, sisi samping \(= \sqrt{5^2 - 3^2} = 4\). Karena \(\alpha\) di Kuadran II, nilai cosinus negatif, sehingga \(\cos\alpha = -\frac{4}{5}\).',
            ],
            [
                'q' => 'Nilai dari \(\cos(-60^\circ) + \sin(-30^\circ)\) adalah ....',
                'opts' => ['\(-1\)', '\(-\frac{1}{2}\)', '\(0\)', '\(\frac{1}{2}\)', '\(1\)'],
                'ans' => 'pilihan_3',
                'sol' => '\(\cos(-60^\circ) = \cos 60^\circ = \frac{1}{2}\) dan \(\sin(-30^\circ) = -\sin 30^\circ = -\frac{1}{2}\). Jumlahnya \(0\).',
            ],
            [
                'q' => 'Nilai dari \(\sin 750^\circ\) adalah ....',
                'opts' => ['\(-\frac{1}{2}\)', '\(0\)', '\(\frac{1}{2}\)', '\(\frac{1}{2}\sqrt{2}\)', '\(\frac{1}{2}\sqrt{3}\)'],
                'ans' => 'pilihan_3',
                'sol' => '\(750^\circ = 2 \times 360^\circ + 30^\circ\), sehingga \(\sin 750^\circ = \sin 30^\circ = \frac{1}{2}\).',
            ],
            [
                'q' => 'Jika \(\tan\theta = \frac{5}{12}\) dan \(\theta\) di Kuadran III, maka nilai \(\sin\theta + \cos\theta\) adalah ....',
                'opts' => ['\(\frac{17}{13}\)', '\(-\frac{17}{13}\)', '\(-\frac{7}{13}\)', '\(\frac{7}{13}\)', '\(-\frac{5}{13}\)'],
                'ans' => 'pilihan_2',
                'sol' => 'Sisi miring \(= \sqrt{5^2 + 12^2} = 13\). Di Kuadran III, \(\sin\theta = -\frac{5}{13}\) dan \(\cos\theta = -\frac{12}{13}\). Jumlahnya \(-\frac{17}{13}\).',
            ],
            [
                'q' => 'Seorang pengamat dengan tinggi mata \(1{,}5\text{ m}\) berdiri \(12\text{ m}\) dari gedung dan melihat puncak gedung dengan sudut elevasi \(60^\circ\). Tinggi gedung tersebut adalah ....',
                'opts' => ['\((1{,}5 + 6\sqrt{3})\text{ m}\)', '\((1{,}5 + 12\sqrt{3})\text{ m}\)', '\((1{,}5 + 12\sqrt{2})\text{ m}\)', '\(13{,}5\text{ m}\)', '\(25{,}5\text{ m}\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(H = 1{,}5 + 12\tan 60^\circ = 1{,}5 + 12\sqrt{3}\text{ m}\).',
            ],
            [
                'q' => 'Dari puncak mercusuar setinggi \(40\text{ m}\) di atas permukaan laut, penjaga melihat sebuah kapal dengan sudut depresi \(30^\circ\). Jarak horizontal kapal ke kaki mercusuar adalah ....',
                'opts' => ['\(20\text{ m}\)', '\(40\text{ m}\)', '\(40\sqrt{2}\text{ m}\)', '\(40\sqrt{3}\text{ m}\)', '\(80\text{ m}\)'],
                'ans' => 'pilihan_4',
                'sol' => 'Sudut depresi \(30^\circ\) sama dengan sudut elevasi dari kapal ke puncak. \(\tan 30^\circ = \frac{40}{d} \Rightarrow \frac{1}{\sqrt{3}} = \frac{40}{d} \Rightarrow d = 40\sqrt{3}\text{ m}\).',
            ],
        ],
    ],

    // =========================================================================
    // 2. TRIGONOMETRI [15] ORDER 2: LUAS SEGITIGA & APLIKASI NAVIGASI
    // =========================================================================
    [
        'category_id' => 15,
        'order'       => 2,
        'materi'      => 'Trigonometri',
        'submateri'   => 'Aturan Sinus & Cosinus',
        'slug'        => 'luas-segitiga-trigonometri-aplikasi-navigasi',
        'title'       => 'Luas Segitiga Trigonometri, Rumus Heron & Aplikasi Navigasi',
        'reading_time'=> 8,
        'excerpt'     => 'Pelajari tiga rumus luas segitiga trigonometri, rumus Heron untuk tiga sisi diketahui, serta penerapan jurusan tiga angka (bearing) pada soal navigasi kapal dan survei.',
        'pkg_code'    => 'TRIG-LUAS-02',
        'pkg_name'    => 'Latihan Luas Segitiga Trigonometri & Navigasi',
        'pkg_desc'    => '8 soal pilihan ganda tentang luas segitiga trigonometri, segi-n beraturan, rumus Heron, dan navigasi jurusan tiga angka beserta pembahasan.',
        'html'        => <<<'HTML'
<h2>1. Tiga Rumus Luas Segitiga Sembarang</h2>
<p>Pada segitiga \(ABC\) dengan panjang sisi \(a, b, c\) di hadapan sudut \(A, B, C\), luas segitiga \(L\) dapat dihitung tanpa mengetahui garis tingginya secara langsung:</p>
<ol>
  <li><strong>Dua sisi dan sudut apit (Sisi–Sudut–Sisi):</strong>
    \[ L = \frac{1}{2} b c \sin A = \frac{1}{2} a c \sin B = \frac{1}{2} a b \sin C \]
  </li>
  <li><strong>Satu sisi dan semua sudut diketahui:</strong>
    \[ L = \frac{a^2 \sin B \sin C}{2 \sin A} \]
  </li>
  <li><strong>Ketiga sisi diketahui (Rumus Heron):</strong> dengan semi-perimeter \(s = \frac{a+b+c}{2}\),
    \[ L = \sqrt{s(s-a)(s-b)(s-c)} \]
  </li>
</ol>

<div class="alert alert-info rounded-3">
  <strong>Ingat!</strong> Luas segi-\(n\) beraturan yang berada di dalam lingkaran berjari-jari \(R\) terdiri atas \(n\) buah segitiga sama kaki dengan sudut pusat \(\frac{360^\circ}{n}\), sehingga \(L_{\text{segi-}n} = \frac{n}{2} R^2 \sin\left(\frac{360^\circ}{n}\right)\).
</div>

<h2>2. Aplikasi Jurusan Tiga Angka (Bearing) pada Navigasi</h2>
<p>Dalam navigasi kapal atau pesawat, arah diukur searah jarum jam dari arah <strong>Utara (\(000^\circ\))</strong>. Jika dua kapal berangkat dari pelabuhan \(O\) dengan jurusan \(\alpha_1\) dan \(\alpha_2\), maka sudut apit lintasan keduanya adalah \(\theta = |\alpha_2 - \alpha_1|\). Jarak kedua kapal setelah menempuh jarak \(d_1\) dan \(d_2\) dihitung dengan <strong>Aturan Cosinus</strong>:</p>
\[
d^2 = d_1^2 + d_2^2 - 2 d_1 d_2 \cos\theta
\]
HTML,
        'questions' => [
            [
                'q' => 'Diketahui segitiga \(ABC\) dengan \(b = 8\text{ cm}\), \(c = 10\text{ cm}\), dan \(\angle A = 30^\circ\). Luas segitiga \(ABC\) adalah ....',
                'opts' => ['\(10\text{ cm}^2\)', '\(20\text{ cm}^2\)', '\(20\sqrt{2}\text{ cm}^2\)', '\(20\sqrt{3}\text{ cm}^2\)', '\(40\text{ cm}^2\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(L = \frac{1}{2} b c \sin A = \frac{1}{2}(8)(10)\sin 30^\circ = 40 \cdot \frac{1}{2} = 20\text{ cm}^2\).',
            ],
            [
                'q' => 'Luas segitiga \(PQR\) dengan \(p = 6\text{ cm}\), \(q = 8\text{ cm}\), dan \(\angle R = 120^\circ\) adalah ....',
                'opts' => ['\(12\text{ cm}^2\)', '\(12\sqrt{2}\text{ cm}^2\)', '\(12\sqrt{3}\text{ cm}^2\)', '\(24\text{ cm}^2\)', '\(24\sqrt{3}\text{ cm}^2\)'],
                'ans' => 'pilihan_3',
                'sol' => '\(L = \frac{1}{2}(6)(8)\sin 120^\circ = 24 \cdot \frac{1}{2}\sqrt{3} = 12\sqrt{3}\text{ cm}^2\).',
            ],
            [
                'q' => 'Luas segitiga yang panjang ketiga sisinya \(5\text{ cm}\), \(6\text{ cm}\), dan \(7\text{ cm}\) adalah ....',
                'opts' => ['\(6\sqrt{3}\text{ cm}^2\)', '\(6\sqrt{6}\text{ cm}^2\)', '\(12\sqrt{2}\text{ cm}^2\)', '\(15\text{ cm}^2\)', '\(18\text{ cm}^2\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(s = \frac{5+6+7}{2} = 9\). Dengan rumus Heron: \(L = \sqrt{9(9-5)(9-6)(9-7)} = \sqrt{9 \cdot 4 \cdot 3 \cdot 2} = 6\sqrt{6}\text{ cm}^2\).',
            ],
            [
                'q' => 'Luas segienam beraturan yang titik sudutnya terletak pada lingkaran berjari-jari \(6\text{ cm}\) adalah ....',
                'opts' => ['\(27\sqrt{3}\text{ cm}^2\)', '\(36\sqrt{3}\text{ cm}^2\)', '\(54\sqrt{3}\text{ cm}^2\)', '\(72\sqrt{3}\text{ cm}^2\)', '\(108\text{ cm}^2\)'],
                'ans' => 'pilihan_3',
                'sol' => 'Sudut pusat tiap segitiga \(=\frac{360^\circ}{6}=60^\circ\). \(L = 6 \times \frac{1}{2}(6)^2 \sin 60^\circ = 108 \cdot \frac{1}{2}\sqrt{3} = 54\sqrt{3}\text{ cm}^2\).',
            ],
            [
                'q' => 'Luas segitiga \(ABC\) adalah \(18\sqrt{2}\text{ cm}^2\). Jika \(a = 6\text{ cm}\) dan \(b = 12\text{ cm}\), maka besar sudut lancip \(C\) adalah ....',
                'opts' => ['\(30^\circ\)', '\(45^\circ\)', '\(60^\circ\)', '\(75^\circ\)', '\(90^\circ\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(18\sqrt{2} = \frac{1}{2}(6)(12)\sin C = 36\sin C \Rightarrow \sin C = \frac{\sqrt{2}}{2} \Rightarrow C = 45^\circ\).',
            ],
            [
                'q' => 'Sebuah jajargenjang memiliki panjang sisi \(8\text{ cm}\) dan \(12\text{ cm}\) dengan salah satu sudutnya \(60^\circ\). Luas jajargenjang tersebut adalah ....',
                'opts' => ['\(24\sqrt{3}\text{ cm}^2\)', '\(48\text{ cm}^2\)', '\(48\sqrt{2}\text{ cm}^2\)', '\(48\sqrt{3}\text{ cm}^2\)', '\(96\text{ cm}^2\)'],
                'ans' => 'pilihan_4',
                'sol' => 'Jajargenjang = 2 segitiga kongruen, sehingga \(L = 8 \times 12 \times \sin 60^\circ = 96 \cdot \frac{1}{2}\sqrt{3} = 48\sqrt{3}\text{ cm}^2\).',
            ],
            [
                'q' => 'Dua kapal berangkat bersama dari pelabuhan \(O\). Kapal A berlayar ke arah \(030^\circ\) sejauh \(10\text{ km}\) dan kapal B berlayar ke arah \(150^\circ\) sejauh \(10\text{ km}\). Jarak kedua kapal saat itu adalah ....',
                'opts' => ['\(10\text{ km}\)', '\(10\sqrt{2}\text{ km}\)', '\(10\sqrt{3}\text{ km}\)', '\(20\text{ km}\)', '\(20\sqrt{3}\text{ km}\)'],
                'ans' => 'pilihan_3',
                'sol' => 'Sudut apit \(\theta = 150^\circ - 30^\circ = 120^\circ\). Dengan Aturan Cosinus: \(d^2 = 10^2 + 10^2 - 2(10)(10)\cos 120^\circ = 200 - 200(-\frac{1}{2}) = 300 \Rightarrow d = 10\sqrt{3}\text{ km}\).',
            ],
            [
                'q' => 'Diketahui segitiga \(ABC\) dengan \(a = 10\text{ cm}\), \(\angle B = 45^\circ\), dan \(\angle C = 105^\circ\). Luas segitiga \(ABC\) adalah ....',
                'opts' => ['\(25(\sqrt{3}+1)\text{ cm}^2\)', '\(25(\sqrt{3}-1)\text{ cm}^2\)', '\(50\sqrt{2}\text{ cm}^2\)', '\(50\text{ cm}^2\)', '\(25\sqrt{6}\text{ cm}^2\)'],
                'ans' => 'pilihan_1',
                'sol' => '\(\angle A = 180^\circ - (45^\circ + 105^\circ) = 30^\circ\). \(\sin 105^\circ = \frac{\sqrt{6}+\sqrt{2}}{4}\). Maka \(L = \frac{10^2 \cdot \frac{\sqrt{2}}{2} \cdot \frac{\sqrt{6}+\sqrt{2}}{4}}{2 \cdot \frac{1}{2}} = 100 \cdot \frac{2\sqrt{3}+2}{8} = 25(\sqrt{3}+1)\text{ cm}^2\).',
            ],
        ],
    ],

    // =========================================================================
    // 3. TRIGONOMETRI [16] ORDER 2: JUMLAH-SELISIH & SUDUT RANGKAP
    // =========================================================================
    [
        'category_id' => 16,
        'order'       => 2,
        'materi'      => 'Trigonometri',
        'submateri'   => 'Identitas & Persamaan Trigonometri',
        'slug'        => 'rumus-jumlah-selisih-sudut-rangkap-trigonometri',
        'title'       => 'Rumus Jumlah & Selisih Sudut, Sudut Rangkap, & Persamaan Kuadrat Trigonometri',
        'reading_time'=> 9,
        'excerpt'     => 'Kuasai rumus sin/cos/tan jumlah dan selisih dua sudut, rumus sudut rangkap 2α, serta teknik pemfaktoran persamaan kuadrat trigonometri untuk UTBK dan Matematika Tingkat Lanjut.',
        'pkg_code'    => 'TRIG-RANGKAP-02',
        'pkg_name'    => 'Latihan Jumlah-Selisih Sudut & Sudut Rangkap',
        'pkg_desc'    => '8 soal pilihan ganda tentang rumus jumlah/selisih sudut, sudut rangkap, dan persamaan kuadrat trigonometri lengkap dengan pembahasan.',
        'html'        => <<<'HTML'
<h2>1. Rumus Jumlah dan Selisih Dua Sudut</h2>
<ul>
  <li>\(\sin(\alpha \pm \beta) = \sin\alpha\cos\beta \pm \cos\alpha\sin\beta\)</li>
  <li>\(\cos(\alpha \pm \beta) = \cos\alpha\cos\beta \mp \sin\alpha\sin\beta\)</li>
  <li>\(\tan(\alpha \pm \beta) = \dfrac{\tan\alpha \pm \tan\beta}{1 \mp \tan\alpha\tan\beta}\)</li>
</ul>

<h2>2. Rumus Sudut Rangkap (\(2\alpha\))</h2>
<p>Dengan menyubstitusikan \(\beta = \alpha\) pada rumus jumlah dua sudut, diperoleh:</p>
<ul>
  <li>\(\sin 2\alpha = 2\sin\alpha\cos\alpha\)</li>
  <li>\(\cos 2\alpha = \cos^2\alpha - \sin^2\alpha = 2\cos^2\alpha - 1 = 1 - 2\sin^2\alpha\)</li>
  <li>\(\tan 2\alpha = \dfrac{2\tan\alpha}{1 - \tan^2\alpha}\)</li>
</ul>

<div class="alert alert-info rounded-3">
  <strong>Ingat!</strong> Saat menyelesaikan persamaan kuadrat trigonometri (misalnya \(\cos 2x + 3\sin x - 2 = 0\)), ubah \(\cos 2x\) agar fungsinya seragam dengan suku linearnya: pilih \(\cos 2x = 1 - 2\sin^2 x\), lalu faktorkan sebagai persamaan kuadrat dalam \(\sin x\).
</div>
HTML,
        'questions' => [
            [
                'q' => 'Nilai eksak dari \(\sin 75^\circ\) adalah ....',
                'opts' => ['\(\frac{1}{4}(\sqrt{6}-\sqrt{2})\)', '\(\frac{1}{4}(\sqrt{6}+\sqrt{2})\)', '\(\frac{1}{2}(\sqrt{3}+1)\)', '\(\frac{1}{4}(\sqrt{3}+\sqrt{2})\)', '\(\frac{1}{2}\sqrt{6}\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(\sin 75^\circ = \sin(45^\circ + 30^\circ) = \sin 45^\circ\cos 30^\circ + \cos 45^\circ\sin 30^\circ = \frac{\sqrt{2}}{2}\cdot\frac{\sqrt{3}}{2} + \frac{\sqrt{2}}{2}\cdot\frac{1}{2} = \frac{1}{4}(\sqrt{6}+\sqrt{2})\).',
            ],
            [
                'q' => 'Nilai dari \(\cos 70^\circ\cos 10^\circ + \sin 70^\circ\sin 10^\circ\) adalah ....',
                'opts' => ['\(-\frac{1}{2}\)', '\(0\)', '\(\frac{1}{2}\)', '\(\frac{1}{2}\sqrt{2}\)', '\(\frac{1}{2}\sqrt{3}\)'],
                'ans' => 'pilihan_3',
                'sol' => 'Gunakan \(\cos(\alpha - \beta) = \cos\alpha\cos\beta + \sin\alpha\sin\beta\). Maka \(\cos(70^\circ - 10^\circ) = \cos 60^\circ = \frac{1}{2}\).',
            ],
            [
                'q' => 'Diketahui \(\sin\alpha = \frac{3}{5}\) dengan \(\alpha\) sudut lancip. Nilai \(\sin 2\alpha\) adalah ....',
                'opts' => ['\(\frac{6}{5}\)', '\(\frac{12}{25}\)', '\(\frac{24}{25}\)', '\(\frac{7}{25}\)', '\(\frac{16}{25}\)'],
                'ans' => 'pilihan_3',
                'sol' => '\(\cos\alpha = \frac{4}{5}\). Maka \(\sin 2\alpha = 2\sin\alpha\cos\alpha = 2\left(\frac{3}{5}\right)\left(\frac{4}{5}\right) = \frac{24}{25}\).',
            ],
            [
                'q' => 'Jika \(\sin\alpha = \frac{3}{5}\), maka nilai \(\cos 2\alpha\) adalah ....',
                'opts' => ['\(\frac{7}{25}\)', '\(-\frac{7}{25}\)', '\(\frac{18}{25}\)', '\(\frac{24}{25}\)', '\(\frac{9}{25}\)'],
                'ans' => 'pilihan_1',
                'sol' => '\(\cos 2\alpha = 1 - 2\sin^2\alpha = 1 - 2\left(\frac{9}{25}\right) = 1 - \frac{18}{25} = \frac{7}{25}\).',
            ],
            [
                'q' => 'Nilai dari \(\dfrac{2\tan 22{,}5^\circ}{1 - \tan^2 22{,}5^\circ}\) adalah ....',
                'opts' => ['\(0\)', '\(\frac{1}{2}\)', '\(\frac{1}{2}\sqrt{2}\)', '\(1\)', '\(\sqrt{3}\)'],
                'ans' => 'pilihan_4',
                'sol' => 'Bentuk tersebut adalah rumus \(\tan 2\alpha\) dengan \(\alpha = 22{,}5^\circ\), sehingga nilainya \(\tan 45^\circ = 1\).',
            ],
            [
                'q' => 'Diketahui \(\tan A = \frac{1}{2}\) dan \(\tan B = \frac{1}{3}\) dengan \(A, B\) sudut lancip. Besar sudut \(A + B\) adalah ....',
                'opts' => ['\(30^\circ\)', '\(45^\circ\)', '\(60^\circ\)', '\(75^\circ\)', '\(90^\circ\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(\tan(A+B) = \frac{\frac{1}{2}+\frac{1}{3}}{1 - \frac{1}{2}\cdot\frac{1}{3}} = \frac{\frac{5}{6}}{\frac{5}{6}} = 1 \Rightarrow A+B = 45^\circ\).',
            ],
            [
                'q' => 'Himpunan penyelesaian dari \(2\sin^2 x - \sin x = 0\) untuk \(0^\circ \le x \le 180^\circ\) adalah ....',
                'opts' => ['\(\{0^\circ, 30^\circ, 150^\circ, 180^\circ\}\)', '\(\{0^\circ, 30^\circ, 180^\circ\}\)', '\(\{30^\circ, 150^\circ\}\)', '\(\{0^\circ, 60^\circ, 120^\circ, 180^\circ\}\)', '\(\{30^\circ, 90^\circ, 150^\circ\}\)'],
                'ans' => 'pilihan_1',
                'sol' => '\(\sin x(2\sin x - 1) = 0 \Rightarrow \sin x = 0\) (\(x = 0^\circ, 180^\circ\)) atau \(\sin x = \frac{1}{2}\) (\(x = 30^\circ, 150^\circ\)).',
            ],
            [
                'q' => 'Nilai dari \(\cos 15^\circ\) adalah ....',
                'opts' => ['\(\frac{1}{4}(\sqrt{6}-\sqrt{2})\)', '\(\frac{1}{4}(\sqrt{6}+\sqrt{2})\)', '\(\frac{1}{2}(\sqrt{6}+\sqrt{2})\)', '\(\frac{1}{4}(\sqrt{3}+1)\)', '\(\frac{1}{2}\sqrt{3}\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(\cos 15^\circ = \cos(45^\circ - 30^\circ) = \cos 45^\circ\cos 30^\circ + \sin 45^\circ\sin 30^\circ = \frac{1}{4}(\sqrt{6}+\sqrt{2})\).',
            ],
        ],
    ],

    // =========================================================================
    // 4. STATISTIKA UNIVARIAT [29] ORDER 2: DATA BERKELOMPOK (KUARTIL, DESIL, SD)
    // =========================================================================
    [
        'category_id' => 29,
        'order'       => 2,
        'materi'      => 'Statistika & Peluang',
        'submateri'   => 'Univariat',
        'slug'        => 'statistika-data-berkelompok-kuartil-desil-simpangan-baku',
        'title'       => 'Statistika Data Berkelompok: Kuartil, Desil, Persentil, Varians & Simpangan Baku',
        'reading_time'=> 9,
        'excerpt'     => 'Panduan lengkap menghitung kuartil, desil, persentil, jangkauan interkuartil, varians, dan simpangan baku pada tabel distribusi frekuensi berkelompok.',
        'pkg_code'    => 'STAT-KELOMPOK-02',
        'pkg_name'    => 'Latihan Statistika Data Berkelompok & Penyebaran',
        'pkg_desc'    => '8 soal pilihan ganda tentang kuartil, desil, jangkauan interkuartil, varians, dan simpangan baku lengkap dengan pembahasan.',
        'html'        => <<<'HTML'
<h2>1. Ukuran Letak Data Berkelompok (Kuartil, Desil, Persentil)</h2>
<p>Pada tabel distribusi frekuensi berkelompok dengan jumlah data \(n\), tepi bawah kelas \(L_i\), frekuensi kumulatif sebelum kelas \(F_k\), frekuensi kelas \(f_i\), dan panjang kelas \(p\):</p>
<ul>
  <li><strong>Kuartil ke-\(i\) (\(i=1,2,3\)):</strong> \(Q_i = L_i + \left(\dfrac{\frac{i}{4}n - F_k}{f_i}\right) p\)</li>
  <li><strong>Desil ke-\(i\) (\(i=1,\dots,9\)):</strong> \(D_i = L_i + \left(\dfrac{\frac{i}{10}n - F_k}{f_i}\right) p\)</li>
  <li><strong>Persentil ke-\(i\) (\(i=1,\dots,99\)):</strong> \(P_i = L_i + \left(\dfrac{\frac{i}{100}n - F_k}{f_i}\right) p\)</li>
</ul>
<p>Dari kuartil, kita memperoleh <strong>Jangkauan Interkuartil</strong> \(H = Q_3 - Q_1\) dan <strong>Simpangan Kuartil</strong> \(Q_d = \frac{1}{2}(Q_3 - Q_1)\).</p>

<h2>2. Varians (\(S^2\)) dan Simpangan Baku (\(S\))</h2>
<p>Simpangan baku mengukur seberapa jauh data menyebar dari rata-ratanya (\(\bar{x}\)):</p>
\[
S^2 = \frac{\sum f_i (x_i - \bar{x})^2}{\sum f_i}, \qquad S = \sqrt{S^2}
\]

<div class="alert alert-info rounded-3">
  <strong>Ingat!</strong> Jika setiap nilai data ditambah/dikurangi konstanta \(k\), maka rata-rata &amp; kuartil ikut bergeser sebesar \(k\), tetapi <strong>jangkauan, varians, dan simpangan baku TIDAK berubah</strong>. Jika setiap data dikali \(a\), simpangan baku ikut dikali \(|a|\) dan varians dikali \(a^2\).
</div>
HTML,
        'questions' => [
            [
                'q' => 'Diketahui data: \(4, 5, 6, 7, 8, 9, 10\). Simpangan kuartil (\(Q_d\)) data tersebut adalah ....',
                'opts' => ['\(1\)', '\(1{,}5\)', '\(2\)', '\(3\)', '\(4\)'],
                'ans' => 'pilihan_3',
                'sol' => 'Data sudah terurut (\(n=7\)). \(Q_2 = 7\), \(Q_1 = 5\), \(Q_3 = 9\). Maka \(Q_d = \frac{1}{2}(9 - 5) = 2\).',
            ],
            [
                'q' => 'Simpangan baku dari data tunggal \(2, 4, 6, 8, 10\) adalah ....',
                'opts' => ['\(2\)', '\(2\sqrt{2}\)', '\(4\)', '\(\sqrt{6}\)', '\(8\)'],
                'ans' => 'pilihan_2',
                'sol' => 'Rata-rata \(\bar{x} = 6\). Varians \(S^2 = \frac{(-4)^2+(-2)^2+0^2+2^2+4^2}{5} = \frac{40}{5} = 8\). Maka \(S = \sqrt{8} = 2\sqrt{2}\).',
            ],
            [
                'q' => 'Suatu kelas memiliki rata-rata nilai \(70\) dan simpangan baku \(6\). Jika setiap nilai siswa ditambah \(5\), maka rata-rata dan simpangan baku barunya adalah ....',
                'opts' => ['\(75\) dan \(11\)', '\(75\) dan \(6\)', '\(70\) dan \(11\)', '\(75\) dan \(30\)', '\(70\) dan \(6\)'],
                'ans' => 'pilihan_2',
                'sol' => 'Penambahan konstanta \(+5\) menggeser rata-rata menjadi \(70+5=75\), sedangkan simpangan baku tetap \(6\).',
            ],
            [
                'q' => 'Suatu kumpulan data memiliki varians \(9\). Jika setiap nilai data dikalikan \(2\) lalu dikurangi \(3\), maka varians barunya adalah ....',
                'opts' => ['\(15\)', '\(18\)', '\(33\)', '\(36\)', '\(81\)'],
                'ans' => 'pilihan_4',
                'sol' => 'Pengurangan \(3\) tidak mengubah varians; perkalian \(2\) mengalikan varians dengan \(2^2 = 4\). Jadi \(S^2_{\text{baru}} = 4 \times 9 = 36\).',
            ],
            [
                'q' => 'Pada tabel distribusi frekuensi dengan \(n = 40\), kelas kuartil bawah (\(Q_1\)) berada pada interval \(50\text{–}54\) dengan frekuensi \(8\) dan frekuensi kumulatif sebelumnya \(6\). Nilai \(Q_1\) adalah ....',
                'opts' => ['\(51{,}0\)', '\(51{,}5\)', '\(52{,}0\)', '\(52{,}5\)', '\(53{,}0\)'],
                'ans' => 'pilihan_3',
                'sol' => '\(L_1 = 49{,}5\), \(p = 5\), \(\frac{1}{4}n = 10\). \(Q_1 = 49{,}5 + \left(\frac{10 - 6}{8}\right)\cdot 5 = 49{,}5 + 2{,}5 = 52{,}0\).',
            ],
            [
                'q' => 'Jika \(Q_1 = 62{,}5\) dan \(Q_3 = 78{,}5\), maka jangkauan interkuartil (\(H\)) data tersebut adalah ....',
                'opts' => ['\(8\)', '\(12\)', '\(16\)', '\(20\)', '\(70{,}5\)'],
                'ans' => 'pilihan_3',
                'sol' => '\(H = Q_3 - Q_1 = 78{,}5 - 62{,}5 = 16\).',
            ],
            [
                'q' => 'Pada data berkelompok berjumlah \(n = 50\), letak Desil ke-6 (\(D_6\)) berada pada data ke-....',
                'opts' => ['\(20\)', '\(25\)', '\(30\)', '\(35\)', '\(40\)'],
                'ans' => 'pilihan_3',
                'sol' => 'Letak \(D_6 = \frac{6}{10} \times 50 = 30\).',
            ],
            [
                'q' => 'Simpangan rata-rata dari data \(3, 5, 7, 9, 11\) adalah ....',
                'opts' => ['\(2{,}0\)', '\(2{,}4\)', '\(2{,}8\)', '\(3{,}0\)', '\(4{,}0\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(\bar{x} = 7\). \(SR = \frac{|3-7|+|5-7|+|7-7|+|9-7|+|11-7|}{5} = \frac{4+2+0+2+4}{5} = \frac{12}{5} = 2{,}4\).',
            ],
        ],
    ],

    // =========================================================================
    // 5. PELUANG [30] ORDER 2: KAIDAH PENCACAHAN & PELUANG BERSYARAT
    // =========================================================================
    [
        'category_id' => 30,
        'order'       => 2,
        'materi'      => 'Statistika & Peluang',
        'submateri'   => 'Peluang',
        'slug'        => 'kaidah-pencacahan-permutasi-kombinasi-peluang-bersyarat',
        'title'       => 'Kaidah Pencacahan (Permutasi & Kombinasi) serta Peluang Bersyarat',
        'reading_time'=> 9,
        'excerpt'     => 'Pahami perbedaan mendasar permutasi dan kombinasi, permutasi siklis, permutasi unsur sama, serta penerapan peluang kejadian bersyarat P(A|B) pada soal UTBK.',
        'pkg_code'    => 'PELUANG-KOMBI-02',
        'pkg_name'    => 'Latihan Permutasi, Kombinasi & Peluang Bersyarat',
        'pkg_desc'    => '8 soal pilihan ganda tentang aturan pengisian tempat, permutasi, kombinasi, dan peluang bersyarat beserta pembahasan bertahap.',
        'html'        => <<<'HTML'
<h2>1. Membedakan Permutasi dan Kombinasi</h2>
<ul>
  <li><strong>Permutasi (Urutan Diperhatikan):</strong> digunakan saat memilih jabatan (ketua–sekretaris), menyusun angka, atau duduk berjajar.
    \[ P(n, r) = \frac{n!}{(n - r)!} \]
  </li>
  <li><strong>Permutasi dengan Unsur Sama:</strong> \(P = \dfrac{n!}{k_1!\, k_2!\, \cdots}\)</li>
  <li><strong>Permutasi Siklis (Melingkar):</strong> \(P_{\text{siklis}} = (n - 1)!\)</li>
  <li><strong>Kombinasi (Urutan TIDAK Diperhatikan):</strong> digunakan saat memilih tim, panitia, jabat tangan, atau mengambil bola sekaligus.
    \[ C(n, r) = \binom{n}{r} = \frac{n!}{r!(n - r)!} \]
  </li>
</ul>

<h2>2. Peluang Kejadian Bersyarat \(P(A \mid B)\)</h2>
<p>Peluang terjadinya kejadian \(A\) dengan syarat kejadian \(B\) telah terjadi lebih dahulu (dengan \(P(B) > 0\)) adalah:</p>
\[
P(A \mid B) = \frac{P(A \cap B)}{P(B)}
\]

<div class="alert alert-info rounded-3">
  <strong>Ingat!</strong> Pengambilan <em>tanpa pengembalian</em> adalah contoh paling sering dari peluang bersyarat: ruang sampel berkurang 1 setelah pengambilan pertama.
</div>
HTML,
        'questions' => [
            [
                'q' => 'Dari \(7\) calon pengurus OSIS akan dipilih Ketua, Sekretaris, dan Bendahara. Banyaknya susunan pengurus yang mungkin dibentuk adalah ....',
                'opts' => ['\(35\)', '\(105\)', '\(210\)', '\(343\)', '\(420\)'],
                'ans' => 'pilihan_3',
                'sol' => 'Jabatan berbeda berarti urutan diperhatikan (Permutasi): \(P(7, 3) = 7 \times 6 \times 5 = 210\).',
            ],
            [
                'q' => 'Dari \(8\) siswa akan dipilih \(3\) orang untuk mewakili sekolah dalam lomba cerdas cermat. Banyaknya cara memilih tim tersebut adalah ....',
                'opts' => ['\(24\)', '\(56\)', '\(112\)', '\(336\)', '\(512\)'],
                'ans' => 'pilihan_2',
                'sol' => 'Memilih tim tidak memperhatikan urutan (Kombinasi): \(C(8, 3) = \frac{8 \times 7 \times 6}{3 \times 2 \times 1} = 56\).',
            ],
            [
                'q' => 'Banyaknya susunan kata berbeda yang dapat dibentuk dari huruf-huruf pada kata <strong>MATEMATIKA</strong> adalah ....',
                'opts' => ['\(75.600\)', '\(151.200\)', '\(302.400\)', '\(604.800\)', '\(3.628.800\)'],
                'ans' => 'pilihan_2',
                'sol' => 'Total \(10\) huruf dengan unsur sama: M(2), A(3), T(2). Maka \(P = \frac{10!}{2!\,3!\,2!} = \frac{3.628.800}{24} = 151.200\).',
            ],
            [
                'q' => 'Enam orang duduk mengelilingi sebuah meja bundar. Banyaknya susunan duduk melingkar yang berbeda adalah ....',
                'opts' => ['\(24\)', '\(60\)', '\(120\)', '\(360\)', '\(720\)'],
                'ans' => 'pilihan_3',
                'sol' => 'Permutasi siklis: \((6 - 1)! = 5! = 120\).',
            ],
            [
                'q' => 'Dari angka \(1, 2, 3, 4, 5, 6\) akan dibentuk bilangan ribuan (4 angka) berlainan yang lebih besar dari \(4000\). Banyaknya bilangan yang terbentuk adalah ....',
                'opts' => ['\(60\)', '\(120\)', '\(180\)', '\(240\)', '\(360\)'],
                'ans' => 'pilihan_3',
                'sol' => 'Digit ribuan: \(\{4, 5, 6\}\) (3 pilihan). Sisa 3 posisi: \(5 \times 4 \times 3\). Total \(= 3 \times 5 \times 4 \times 3 = 180\).',
            ],
            [
                'q' => 'Dalam sebuah kotak terdapat \(5\) bola merah dan \(3\) bola biru. Diambil \(2\) bola sekaligus secara acak. Peluang terambil keduanya bola merah adalah ....',
                'opts' => ['\(\frac{5}{14}\)', '\(\frac{5}{28}\)', '\(\frac{10}{28}\)', '\(\frac{25}{64}\)', '\(\frac{3}{14}\)'],
                'ans' => 'pilihan_1',
                'sol' => '\(n(S) = C(8,2) = 28\) dan \(n(A) = C(5,2) = 10\). Peluang \(= \frac{10}{28} = \frac{5}{14}\).',
            ],
            [
                'q' => 'Diketahui \(P(A \cap B) = 0{,}24\) dan \(P(B) = 0{,}60\). Nilai peluang bersyarat \(P(A \mid B)\) adalah ....',
                'opts' => ['\(0{,}144\)', '\(0{,}36\)', '\(0{,}40\)', '\(0{,}60\)', '\(0{,}84\)'],
                'ans' => 'pilihan_3',
                'sol' => '\(P(A \mid B) = \frac{P(A \cap B)}{P(B)} = \frac{0{,}24}{0{,}60} = 0{,}40\).',
            ],
            [
                'q' => 'Sebuah dadu bersisi enam dilempar sekali. Peluang muncul mata dadu prima dengan syarat yang muncul adalah bilangan ganjil adalah ....',
                'opts' => ['\(\frac{1}{6}\)', '\(\frac{1}{3}\)', '\(\frac{1}{2}\)', '\(\frac{2}{3}\)', '\(\frac{5}{6}\)'],
                'ans' => 'pilihan_4',
                'sol' => 'Syarat \(B = \{1, 3, 5\}\) (3 anggota). Yang prima di dalam \(B\) adalah \(\{3, 5\}\) (2 anggota). Jadi \(P(\text{Prima}\mid\text{Ganjil}) = \frac{2}{3}\).',
            ],
        ],
    ],

    // =========================================================================
    // 6. LOGIKA MATEMATIKA [33] ORDER 1: MATERI INTI LOGIKA & PENARIKAN KESIMPULAN
    // =========================================================================
    [
        'category_id' => 33,
        'order'       => 1,
        'materi'      => 'Logika & Matematika Diskrit',
        'submateri'   => 'Logika Matematika',
        'slug'        => 'logika-matematika-tabel-kebenaran-penarikan-kesimpulan',
        'title'       => 'Logika Matematika: Pernyataan, Tabel Kebenaran, Ekuivalensi & Penarikan Kesimpulan',
        'reading_time'=> 9,
        'excerpt'     => 'Kuasai pernyataan majemuk (konjungsi, disjungsi, implikasi, biimplikasi), negasi, kontraposisi, serta tiga hukum penarikan kesimpulan sah (Modus Ponens, Tollens, dan Silogisme).',
        'pkg_code'    => 'LOGIKA-INTI-01',
        'pkg_name'    => 'Latihan Logika Matematika & Penarikan Kesimpulan',
        'pkg_desc'    => '8 soal pilihan ganda tentang nilai kebenaran, negasi implikasi, kontraposisi, serta Modus Ponens, Tollens, dan Silogisme.',
        'html'        => <<<'HTML'
<h2>1. Operator Logika &amp; Tabel Kebenaran</h2>
<p>Sebuah <strong>pernyataan (proposisi)</strong> adalah kalimat deklaratif yang bernilai <strong>Benar (B)</strong> saja atau <strong>Salah (S)</strong> saja, tidak keduanya.</p>
<div class="table-responsive my-3">
<table class="table table-bordered table-sm text-center align-middle">
  <thead class="table-light">
    <tr><th>\(p\)</th><th>\(q\)</th><th>Konjungsi (\(p \land q\))</th><th>Disjungsi (\(p \lor q\))</th><th>Implikasi (\(p \Rightarrow q\))</th><th>Biimplikasi (\(p \Leftrightarrow q\))</th></tr>
  </thead>
  <tbody>
    <tr><td>B</td><td>B</td><td>B</td><td>B</td><td>B</td><td>B</td></tr>
    <tr><td>B</td><td>S</td><td>S</td><td>B</td><td><strong>S</strong></td><td>S</td></tr>
    <tr><td>S</td><td>B</td><td>S</td><td>B</td><td>B</td><td>S</td></tr>
    <tr><td>S</td><td>S</td><td>S</td><td>S</td><td>B</td><td>B</td></tr>
  </tbody>
</table>
</div>

<h2>2. Ekuivalensi Logis &amp; Negasi Penting</h2>
<ul>
  <li><strong>Ekuivalensi Implikasi:</strong> \(p \Rightarrow q \equiv \sim p \lor q \equiv \sim q \Rightarrow \sim p\) (<em>Kontraposisi</em>).</li>
  <li><strong>Negasi Implikasi:</strong> \(\sim(p \Rightarrow q) \equiv p \land \sim q\).</li>
  <li><strong>Hukum De Morgan:</strong> \(\sim(p \land q) \equiv \sim p \lor \sim q\) dan \(\sim(p \lor q) \equiv \sim p \land \sim q\).</li>
</ul>

<h2>3. Tiga Aturan Penarikan Kesimpulan yang Sah</h2>
<ol>
  <li><strong>Modus Ponens:</strong> Premis 1: \(p \Rightarrow q\), Premis 2: \(p\) &nbsp;\(\therefore\; q\).</li>
  <li><strong>Modus Tollens:</strong> Premis 1: \(p \Rightarrow q\), Premis 2: \(\sim q\) &nbsp;\(\therefore\; \sim p\).</li>
  <li><strong>Silogisme:</strong> Premis 1: \(p \Rightarrow q\), Premis 2: \(q \Rightarrow r\) &nbsp;\(\therefore\; p \Rightarrow r\).</li>
</ol>

<div class="alert alert-info rounded-3">
  <strong>Ingat!</strong> Implikasi \(p \Rightarrow q\) hanya bernilai <strong>Salah</strong> jika anteseden \(p\) Benar dan konsekuen \(q\) Salah. Selain itu, suatu implikasi selalu ekuivalen dengan <strong>kontraposisinya</strong> (\(\sim q \Rightarrow \sim p\)), bukan dengan konvers atau inversnya.
</div>
HTML,
        'questions' => [
            [
                'q' => 'Ingkaran (negasi) dari pernyataan: <em>"Jika hujan turun, maka jalanan menjadi basah"</em> adalah ....',
                'opts' => [
                    'Jika tidak hujan, maka jalanan tidak basah',
                    'Hujan turun dan jalanan tidak menjadi basah',
                    'Hujan tidak turun atau jalanan menjadi basah',
                    'Jika jalanan tidak basah, maka tidak hujan',
                    'Hujan tidak turun dan jalanan tidak basah',
                ],
                'ans' => 'pilihan_2',
                'sol' => 'Negasi dari \(p \Rightarrow q\) adalah \(p \land \sim q\): "Hujan turun dan jalanan tidak menjadi basah".',
            ],
            [
                'q' => 'Pernyataan yang ekuivalen secara logis dengan <em>"Jika siswa rajin berlatih, maka nilai ujiannya meningkat"</em> adalah ....',
                'opts' => [
                    'Jika nilai ujian meningkat, maka siswa rajin berlatih',
                    'Jika siswa tidak rajin berlatih, maka nilai ujian tidak meningkat',
                    'Jika nilai ujian tidak meningkat, maka siswa tidak rajin berlatih',
                    'Siswa rajin berlatih dan nilai ujian tidak meningkat',
                    'Siswa tidak rajin berlatih dan nilai ujian meningkat',
                ],
                'ans' => 'pilihan_3',
                'sol' => 'Implikasi \(p \Rightarrow q\) selalu ekuivalen dengan kontraposisinya \(\sim q \Rightarrow \sim p\): "Jika nilai ujian tidak meningkat, maka siswa tidak rajin berlatih".',
            ],
            [
                'q' => 'Diketahui premis-premis:<br>Premis 1: Jika hari ini libur, maka Andi pergi ke pantai.<br>Premis 2: Andi tidak pergi ke pantai.<br>Kesimpulan yang sah adalah ....',
                'opts' => ['Hari ini libur', 'Hari ini tidak libur', 'Andi pergi ke gunung', 'Jika Andi ke pantai, hari ini libur', 'Tidak dapat disimpulkan'],
                'ans' => 'pilihan_2',
                'sol' => 'Bentuk \(p \Rightarrow q\) dan \(\sim q\) menghasilkan \(\sim p\) (Modus Tollens): "Hari ini tidak libur".',
            ],
            [
                'q' => 'Diketahui premis-premis:<br>Premis 1: Jika \(x > 5\), maka \(x^2 > 25\).<br>Premis 2: Jika \(x^2 > 25\), maka \(x^2 + 1 > 26\).<br>Kesimpulan yang sah berdasarkan silogisme adalah ....',
                'opts' => ['Jika \(x > 5\), maka \(x^2 + 1 > 26\)', 'Jika \(x^2 + 1 > 26\), maka \(x > 5\)', '\(x > 5\) dan \(x^2 > 25\)', 'Jika \(x \le 5\), maka \(x^2 + 1 \le 26\)', '\(x^2 + 1 > 26\)'],
                'ans' => 'pilihan_1',
                'sol' => 'Dengan Silogisme (\(p \Rightarrow q\) dan \(q \Rightarrow r\)), diperoleh \(p \Rightarrow r\): "Jika \(x > 5\), maka \(x^2 + 1 > 26\)".',
            ],
            [
                'q' => 'Jika pernyataan \(p\) bernilai Benar dan \(q\) bernilai Salah, maka pernyataan majemuk berikut yang bernilai <strong>Benar</strong> adalah ....',
                'opts' => ['\(p \land q\)', '\(p \Rightarrow q\)', '\(p \Leftrightarrow q\)', '\(\sim p \lor q\)', '\(q \Rightarrow p\)'],
                'ans' => 'pilihan_5',
                'sol' => 'Untuk \(q = \text{S}\) dan \(p = \text{B}\), implikasi \(q \Rightarrow p\) (S \(\Rightarrow\) B) bernilai Benar.',
            ],
            [
                'q' => 'Negasi dari pernyataan berkuantor: <em>"Semua siswa kelas XII lulus ujian matematika"</em> adalah ....',
                'opts' => [
                    'Semua siswa kelas XII tidak lulus ujian matematika',
                    'Tidak ada siswa kelas XII yang lulus ujian matematika',
                    'Ada siswa kelas XII yang tidak lulus ujian matematika',
                    'Beberapa siswa kelas XII lulus ujian matematika',
                    'Siswa kelas XII pasti lulus ujian matematika',
                ],
                'ans' => 'pilihan_3',
                'sol' => 'Negasi dari kuantor universal \(\forall x, P(x)\) adalah kuantor eksistensial \(\exists x, \sim P(x)\): "Ada siswa kelas XII yang tidak lulus ujian matematika".',
            ],
            [
                'q' => 'Pernyataan \(\sim(p \lor \sim q)\) menurut Hukum De Morgan ekuivalen dengan ....',
                'opts' => ['\(\sim p \lor q\)', '\(\sim p \land q\)', '\(\sim p \land \sim q\)', '\(p \land q\)', '\(p \lor \sim q\)'],
                'ans' => 'pilihan_2',
                'sol' => '\(\sim(p \lor \sim q) \equiv \sim p \land \sim(\sim q) \equiv \sim p \land q\).',
            ],
            [
                'q' => 'Agar implikasi <em>"Jika \(2x - 4 = 6\), maka \(5\) adalah bilangan genap"</em> bernilai <strong>Benar</strong>, maka nilai \(x\) yang memenuhi adalah ....',
                'opts' => ['\(x = 5\)', '\(x \ne 5\)', '\(x = 1\)', '\(x = 3\)', 'Semua bilangan real \(x\)'],
                'ans' => 'pilihan_2',
                'sol' => 'Konsekuen ("\(5\) adalah bilangan genap") bernilai Salah. Agar implikasi bernilai Benar, anteseden harus Salah, yaitu \(2x - 4 \ne 6 \Rightarrow x \ne 5\).',
            ],
        ],
    ],
];

$insertedContents = 0;
$insertedPkgs = 0;
$insertedQs = 0;

foreach ($modules as $m) {
    // 1. Upsert content by slug
    $st = $pdo->prepare('SELECT id FROM contents WHERE slug = ? LIMIT 1');
    $st->execute([$m['slug']]);
    $contentId = (int)$st->fetchColumn();

    if ($contentId > 0) {
        $upd = $pdo->prepare('UPDATE contents SET title=?, materi=?, submateri=?, category_id=?, `order`=?, reading_time=?, excerpt=?, content_html=?, status="published", updated_at=NOW() WHERE id=?');
        $upd->execute([$m['title'], $m['materi'], $m['submateri'], $m['category_id'], $m['order'], $m['reading_time'], $m['excerpt'], $m['html'], $contentId]);
    } else {
        $ins = $pdo->prepare('INSERT INTO contents (type, title, slug, materi, submateri, category_id, `order`, reading_time, excerpt, content_html, status, published_at, created_at, updated_at) VALUES ("materi", ?, ?, ?, ?, ?, ?, ?, ?, ?, "published", NOW(), NOW(), NOW())');
        $ins->execute([$m['title'], $m['slug'], $m['materi'], $m['submateri'], $m['category_id'], $m['order'], $m['reading_time'], $m['excerpt'], $m['html']]);
        $contentId = (int)$pdo->lastInsertId();
        $insertedContents++;
    }

    // 2. Upsert package by code
    $stPkg = $pdo->prepare('SELECT id FROM packages WHERE code = ? LIMIT 1');
    $stPkg->execute([$m['pkg_code']]);
    $pkgId = (int)$stPkg->fetchColumn();

    if ($pkgId === 0) {
        $insPkg = $pdo->prepare('INSERT INTO packages (code, name, subject_id, materi, submateri, category_id, `order`, intro_content_id, description, show_answers_public, status, published_at, created_at, is_exam) VALUES (?, ?, 2, ?, ?, ?, ?, ?, ?, 1, "published", NOW(), NOW(), 0)');
        $insPkg->execute([$m['pkg_code'], $m['pkg_name'], $m['materi'], $m['submateri'], $m['category_id'], $m['order'], $contentId, $m['pkg_desc']]);
        $pkgId = (int)$pdo->lastInsertId();
        $insertedPkgs++;

        // 3. Insert questions & attach to package
        $insQ = $pdo->prepare('INSERT INTO questions (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri, created_at) VALUES (2, ?, "Pilihan Ganda", ?, ?, ?, ?, ?, ?, ?, "published", ?, ?, NOW())');
        $insLink = $pdo->prepare('INSERT INTO package_questions (package_id, question_id, question_number, added_at) VALUES (?, ?, ?, NOW())');

        foreach ($m['questions'] as $idx => $q) {
            $insQ->execute([
                $q['q'],
                $q['opts'][0], $q['opts'][1], $q['opts'][2], $q['opts'][3], $q['opts'][4],
                $q['ans'],
                $q['sol'],
                $m['materi'],
                $m['submateri'],
            ]);
            $qId = (int)$pdo->lastInsertId();
            $insLink->execute([$pkgId, $qId, $idx + 1]);
            $insertedQs++;
        }
    }
    echo "OK [{$m['pkg_code']}] content_id={$contentId} pkg_id={$pkgId}\n";
}

echo "SUMMARY: new_contents={$insertedContents}, new_packages={$insertedPkgs}, new_questions={$insertedQs}\n";
