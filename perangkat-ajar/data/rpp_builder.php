<?php
/**
 * perangkat-ajar/data/rpp_builder.php
 * Generator HTML RPP / Modul Ajar Plus Standar Supervisi Kurikulum Merdeka
 * Berbasis Pembelajaran Mendalam (Deep Learning) & STEM — 5 Halaman A4 Terstruktur.
 *
 * Struktur halaman (terpisah tegas dengan <div class="pa-page-break"></div>):
 *   Halaman 1: Informasi Umum, Profil Lulusan, CP/TP/IKTP, Pemahaman Bermakna, Pertanyaan Pemantik, & 4 Pilar STEM
 *   Halaman 2: Prinsip Deep Learning, Skenario Langkah Pembelajaran Rinci (Memahami-Mengaplikasi-Merefleksi), Diferensiasi, Remedial/Pengayaan, & Refleksi
 *   Halaman 3: Lampiran 1 — Ringkasan Materi Esensial & Contoh Soal Kontekstual STEM
 *   Halaman 4: Lampiran 2 — LKPD Berbasis STEM Siap Cetak Siswa
 *   Halaman 5: Lampiran 3 — Asesmen Formatif, Rubrik Penilaian Proyek STEM (Skala 1-4), Glosarium, & Daftar Pustaka
 */

declare(strict_types=1);

function pa_build_rpp_stem_html(array $s): string
{
    $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

    $mapel      = $e($s['mapel'] ?? 'Matematika Wajib');
    $fase       = $e($s['fase'] ?? 'Fase E');
    $kelas      = $e($s['kelas'] ?? 'X');
    $semester   = $e($s['semester'] ?? 'Ganjil');
    $bab        = $e($s['bab'] ?? '');
    $jp         = $e($s['jp'] ?? '12 JP (4 Pertemuan × 3 JP)');
    $model      = $s['model'] ?? '<em>Problem Based Learning</em> (PBL) Terintegrasi <strong>STEM</strong>';
    $awal       = $e($s['kompetensi_awal'] ?? 'Operasi hitung bilangan real dan pemodelan aljabar dasar.');
    $profil     = $s['profil_lulusan'] ?? '<strong>Penalaran Kritis</strong>, <strong>Kreativitas</strong>, <strong>Kolaborasi</strong>, <strong>Kemandirian</strong>, dan <strong>Komunikasi</strong>.';
    $sarpras    = $e($s['sarpras'] ?? 'Papan tulis, proyektor, LKPD STEM cetak, kalkulator ilmiah, dan gawai/laptop siswa (Desmos / GeoGebra / Spreadsheet).');
    $kodeTp     = $e($s['kode_tp'] ?? 'M.10.1');
    $cp         = $s['cp'] ?? '';
    $tp         = $s['tp'] ?? '';
    $iktp       = $s['iktp'] ?? [];
    $bermakna   = $s['pemahaman_bermakna'] ?? '';
    $pemantik   = $s['pertanyaan_pemantik'] ?? [];
    $stem       = $s['stem'] ?? ['S' => '', 'T' => '', 'E' => '', 'M' => ''];

    $pendahuluan  = $s['pendahuluan'] ?? '';
    $memahami     = $s['memahami'] ?? '';
    $mengaplikasi = $s['mengaplikasi'] ?? '';
    $merefleksi   = $s['merefleksi'] ?? '';
    $penutup      = $s['penutup'] ?? '';

    $difBimbingan = $s['dif_bimbingan'] ?? 'Diberikan kartu rumus bantu, contoh soal bertahap (<em>scaffolding</em>), dan pendampingan intensif guru dalam kelompok kecil.';
    $difCukup     = $s['dif_cukup'] ?? 'Menyelesaikan LKPD STEM standar secara kolaboratif dalam kelompok heterogen dengan umpan balik berkala.';
    $difMahir     = $s['dif_mahir'] ?? 'Diberikan tantangan perluasan kasus HOTS/STEM (analisis sensitivitas parameter atau pemodelan digital mandiri) dan berperan sebagai tutor sebaya.';

    $materiHtml   = $s['materi_html'] ?? '';
    $contohHtml   = $s['contoh_html'] ?? '';
    $lkpdJudul    = $e($s['lkpd_judul'] ?? ('Eksplorasi STEM — ' . ($s['bab'] ?? '')));
    $lkpdTujuan   = $s['lkpd_tujuan'] ?? '';
    $lkpdAlat     = $e($s['lkpd_alat'] ?? 'Alat tulis, penggaris, kalkulator ilmiah / gawai (Desmos / GeoGebra / Spreadsheet), dan lembar LKPD.');
    $lkpdKonteks  = $s['lkpd_konteks'] ?? '';
    $lkpdTugas    = $s['lkpd_tugas'] ?? [];
    $formatif     = $s['formatif_html'] ?? '';
    $glosarium    = $s['glosarium'] ?? [];

    $iktpHtml = '';
    foreach ($iktp as $item) {
        $iktpHtml .= '<li>' . $item . '</li>';
    }

    $pemantikHtml = '';
    foreach ($pemantik as $q) {
        $pemantikHtml .= '<li><em>"' . $q . '"</em></li>';
    }

    $lkpdTugasHtml = '';
    foreach ($lkpdTugas as $t) {
        $lkpdTugasHtml .= '<li>' . $t . '</li>';
    }

    $glosHtml = '';
    foreach ($glosarium as $term => $def) {
        $glosHtml .= '<li><strong>' . $e((string)$term) . ':</strong> ' . $def . '</li>';
    }

    return <<<HTML
<!-- ==================== HALAMAN 1: INFORMASI UMUM & KOMPONEN INTI ==================== -->
<h2 class="pa-sec">A. Informasi Umum Modul Ajar</h2>
<p class="pa-intro-note">Bagian ini merangkum identitas administratif, prasyarat kompetensi awal, serta profil lulusan yang ditumbuhkan selama proses pembelajaran berlangsung.</p>
<table class="pa-table">
  <tbody>
    <tr><td style="width:24%"><strong>Mata Pelajaran</strong></td><td style="width:26%">{$mapel}</td><td style="width:24%"><strong>Fase / Kelas</strong></td><td style="width:26%">{$fase} / Kelas {$kelas}</td></tr>
    <tr><td><strong>Bab / Topik Utama</strong></td><td>{$bab}</td><td><strong>Semester / Alokasi</strong></td><td>{$semester} / {$jp}</td></tr>
    <tr><td><strong>Model Pembelajaran</strong></td><td>{$model}</td><td><strong>Pendekatan</strong></td><td><strong>Pembelajaran Mendalam (Deep Learning)</strong></td></tr>
    <tr><td><strong>Target Peserta Didik</strong></td><td>Peserta didik reguler / heterogen (30–36 siswa)</td><td><strong>Kode TP (ATP)</strong></td><td><strong>{$kodeTp}</strong></td></tr>
    <tr><td><strong>Kompetensi Awal</strong></td><td colspan="3">{$awal}</td></tr>
    <tr><td><strong>8 Dimensi Profil Lulusan</strong></td><td colspan="3">{$profil}</td></tr>
    <tr><td><strong>Sarana &amp; Prasarana</strong></td><td colspan="3">{$sarpras}</td></tr>
  </tbody>
</table>

<h2 class="pa-sec">B. Capaian Pembelajaran (CP), Tujuan Pembelajaran (TP), &amp; IKTP</h2>
<p class="pa-intro-note">Rumusan tujuan pembelajaran diturunkan langsung dari CP resmi BSKAP 2024 dan diuraikan menjadi Indikator Ketercapaian Tujuan Pembelajaran (IKTP) agar mudah diukur pada asesmen.</p>
<div class="pa-box">
  <p style="margin:0 0 5px"><strong>Capaian Pembelajaran ({$fase}):</strong> {$cp}</p>
  <p style="margin:0 0 5px"><strong>Tujuan Pembelajaran ({$kodeTp}):</strong> {$tp}</p>
  <p style="margin:0 0 3px"><strong>Indikator Ketercapaian Tujuan Pembelajaran (IKTP):</strong></p>
  <ol style="margin:0 0 0 18px;padding:0">{$iktpHtml}</ol>
</div>

<h2 class="pa-sec">C. Pemahaman Bermakna, Pertanyaan Pemantik, &amp; Integrasi STEM</h2>
<p class="pa-intro-note">Pemahaman bermakna menjelaskan manfaat jangka panjang materi dalam kehidupan nyata, sedangkan tabel STEM memetakan keterpaduan Sains, Teknologi, Rekayasa, dan Matematika secara eksplisit.</p>
<p style="margin:4px 0 6px"><strong>Pemahaman Bermakna:</strong> {$bermakna}</p>
<p style="margin:4px 0 3px"><strong>Pertanyaan Pemantik (Membangun Rasa Ingin Tahu):</strong></p>
<ol style="margin:0 0 8px 18px;padding:0">{$pemantikHtml}</ol>

<table class="pa-table">
  <thead>
    <tr>
      <th style="width:25%">S — Science (Sains)</th>
      <th style="width:25%">T — Technology (Teknologi)</th>
      <th style="width:25%">E — Engineering (Rekayasa)</th>
      <th style="width:25%">M — Mathematics (Matematika)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>{$stem['S']}</td>
      <td>{$stem['T']}</td>
      <td>{$stem['E']}</td>
      <td>{$stem['M']}</td>
    </tr>
  </tbody>
</table>

<!-- ==================== HALAMAN 2: LANGKAH PEMBELAJARAN MENDALAM ==================== -->
<div class="pa-page-break"></div>
<h2 class="pa-sec">D. Kerangka &amp; Skenario Pembelajaran Mendalam (Deep Learning)</h2>
<p class="pa-intro-note">Alur pembelajaran disusun berlandaskan tiga prinsip Pembelajaran Mendalam—<strong>Berkesadaran (Mindful)</strong>, <strong>Bermakna (Meaningful)</strong>, dan <strong>Menggembirakan (Joyful)</strong>—melalui tiga tahap pengalaman belajar: <em>Memahami, Mengaplikasi,</em> dan <em>Merefleksi</em>.</p>

<table class="pa-table">
  <thead>
    <tr>
      <th style="width:16%">Tahap &amp; Durasi</th>
      <th style="width:20%">Pengalaman &amp; Prinsip</th>
      <th style="width:64%">Rincian Aktivitas Guru dan Peserta Didik</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>1. Pendahuluan</strong><br>(15 Menit)</td>
      <td><em>Berkesadaran &amp; Menggembirakan</em><br><small>(Orientasi &amp; Apersepsi)</small></td>
      <td>{$pendahuluan}</td>
    </tr>
    <tr>
      <td><strong>2. Kegiatan Inti — Tahap I</strong><br>(30 Menit)</td>
      <td><strong>MEMAHAMI</strong><br><em>Bermakna</em><br><small>(Eksplorasi Konsep)</small></td>
      <td>{$memahami}</td>
    </tr>
    <tr>
      <td><strong>3. Kegiatan Inti — Tahap II</strong><br>(45 Menit)</td>
      <td><strong>MENGAPLIKASI</strong><br><em>Bermakna &amp; Menggembirakan</em><br><small>(Penyelidikan &amp; Karya STEM)</small></td>
      <td>{$mengaplikasi}</td>
    </tr>
    <tr>
      <td><strong>4. Kegiatan Inti — Tahap III</strong><br>(25 Menit)</td>
      <td><strong>MEREFLEKSI</strong><br><em>Berkesadaran</em><br><small>(Presentasi &amp; Verifikasi)</small></td>
      <td>{$merefleksi}</td>
    </tr>
    <tr>
      <td><strong>5. Penutup</strong><br>(20 Menit)</td>
      <td><em>Berkesadaran &amp; Tindak Lanjut</em><br><small>(Sintesis &amp; Formatif)</small></td>
      <td>{$penutup}</td>
    </tr>
  </tbody>
</table>

<h2 class="pa-sec">E. Strategi Diferensiasi, Pengayaan, Remedial, &amp; Refleksi</h2>
<p class="pa-intro-note">Diferensiasi memastikan setiap peserta didik terlayani sesuai tingkat kesiapan belajarnya berdasarkan hasil asesmen diagnostik awal.</p>
<table class="pa-table">
  <thead>
    <tr><th style="width:22%">Kelompok Kesiapan</th><th style="width:78%">Layanan Diferensiasi (Konten, Proses, &amp; Produk)</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Perlu Bimbingan</strong><br><small>(Skor Diagnostik &lt; 60)</small></td><td>{$difBimbingan}</td></tr>
    <tr><td><strong>Berkembang / Cukup</strong><br><small>(Skor Diagnostik 60–80)</small></td><td>{$difCukup}</td></tr>
    <tr><td><strong>Mahir / Siap Tantangan</strong><br><small>(Skor Diagnostik &gt; 80)</small></td><td>{$difMahir}</td></tr>
  </tbody>
</table>

<div class="pa-box">
  <strong>Refleksi Pembelajaran:</strong>
  <ul style="margin:4px 0 0 18px;padding:0">
    <li><strong>Refleksi Guru:</strong> Apakah seluruh peserta didik terlibat aktif pada tahap eksplorasi STEM? Bagian konsep mana yang paling banyak menimbulkan miskonsepsi dan perlu penguatan ulang?</li>
    <li><strong>Refleksi Peserta Didik:</strong> (1) Konsep baru apa yang paling saya pahami hari ini? (2) Bagaimana matematika pada bab ini membantu menyelesaikan masalah nyata di sekitar saya? (3) Langkah mana yang masih perlu saya latih lagi?</li>
  </ul>
</div>

<!-- ==================== HALAMAN 3: RINGKASAN MATERI & CONTOH SOAL ==================== -->
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN 1: Ringkasan Materi Esensial &amp; Contoh Soal Terbimbing</h2>
<p class="pa-intro-note">Ringkasan materi ini dapat dibagikan langsung sebagai bahan bacaan pendamping agar peserta didik memiliki rujukan konsep dan notasi matematika yang baku.</p>
{$materiHtml}

<h3 style="font-family:Arial,Helvetica,sans-serif;font-size:10.2pt;margin:10px 0 5px;color:#1e3a8a">Contoh Soal Kontekstual STEM &amp; Pembahasan Langkah demi Langkah</h3>
<div class="pa-box">
  {$contohHtml}
</div>

<!-- ==================== HALAMAN 4: LKPD STEM SIAP CETAK SISWA ==================== -->
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN 2: Lembar Kerja Peserta Didik (LKPD) Berbasis STEM</h2>
<p class="pa-intro-note">Halaman ini dirancang khusus agar dapat langsung difotokopi dan dibagikan kepada kelompok belajar peserta didik.</p>
<table class="pa-table" style="margin-bottom:8px">
  <tbody>
    <tr><td style="width:18%"><strong>Nama Kelompok</strong></td><td style="width:32%">: .............................................</td><td style="width:18%"><strong>Kelas / Tanggal</strong></td><td style="width:32%">: {$kelas}-..... / .....................</td></tr>
    <tr><td><strong>Anggota</strong></td><td colspan="3">: 1. ............................ &nbsp; 2. ............................ &nbsp; 3. ............................ &nbsp; 4. ............................</td></tr>
  </tbody>
</table>

<div class="pa-box">
  <p style="margin:0 0 4px"><strong>Judul Kegiatan:</strong> {$lkpdJudul}</p>
  <p style="margin:0 0 4px"><strong>Tujuan Kegiatan:</strong> {$lkpdTujuan}</p>
  <p style="margin:0"><strong>Alat &amp; Bahan:</strong> {$lkpdAlat}</p>
</div>

<p style="margin:6px 0 4px"><strong>Orientasi Masalah STEM:</strong> {$lkpdKonteks}</p>
<p style="margin:6px 0 3px"><strong>Langkah Kerja &amp; Pertanyaan Penyelidikan:</strong></p>
<ol style="margin:0 0 10px 18px;padding:0;line-height:1.55">{$lkpdTugasHtml}</ol>

<div style="border:1px solid #64748b;border-radius:4px;padding:8px 10px;min-height:115px;margin-top:8px">
  <div style="font-family:Arial,Helvetica,sans-serif;font-size:9pt;font-weight:700;color:#334155;margin-bottom:6px">Ruang Perhitungan, Sketsa Grafik, &amp; Kesimpulan Kelompok:</div>
  <div style="border-bottom:1px dotted #94a3b8;height:22px"></div>
  <div style="border-bottom:1px dotted #94a3b8;height:22px"></div>
  <div style="border-bottom:1px dotted #94a3b8;height:22px"></div>
  <div style="border-bottom:1px dotted #94a3b8;height:22px"></div>
</div>

<!-- ==================== HALAMAN 5: ASESMEN FORMATIF, RUBRIK, GLOSARIUM & PUSTAKA ==================== -->
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN 3: Asesmen Formatif, Rubrik Penilaian STEM, Glosarium &amp; Daftar Pustaka</h2>
<p class="pa-intro-note">Instrumen penilaian ini digunakan guru untuk memantau ketercapaian IKTP secara objektif, meliputi penilaian pengetahuan singkat dan rubrik kinerja proyek/diskusi STEM.</p>

<div class="pa-box">
  <strong>Kuis Formatif Cepat (Exit Ticket — 10 Menit Akhir):</strong>
  {$formatif}
</div>

<h3 style="font-family:Arial,Helvetica,sans-serif;font-size:10pt;margin:10px 0 5px;color:#1e3a8a">Rubrik Penilaian Kinerja LKPD &amp; Proyek STEM (Skala 1–4)</h3>
<table class="pa-table">
  <thead>
    <tr>
      <th style="width:20%">Aspek Penilaian</th>
      <th style="width:20%">Skor 4 (Sangat Baik)</th>
      <th style="width:20%">Skor 3 (Baik)</th>
      <th style="width:20%">Skor 2 (Cukup)</th>
      <th style="width:20%">Skor 1 (Perlu Bimbingan)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Pemodelan Matematis</strong></td>
      <td>Model &amp; rumus 100% tepat, variabel jelas, langkah sistematis.</td>
      <td>Model tepat, terdapat 1 kekeliruan kecil pada penulisan simbol.</td>
      <td>Model kurang lengkap, masih perlu arahan guru untuk menyusun persamaan.</td>
      <td>Belum mampu mengubah masalah STEM menjadi model matematika.</td>
    </tr>
    <tr>
      <td><strong>Ketepatan Perhitungan &amp; Analisis</strong></td>
      <td>Seluruh perhitungan akurat dan kesimpulan sesuai konteks nyata.</td>
      <td>Perhitungan benar namun interpretasi konteks kurang mendalam.</td>
      <td>Terdapat beberapa kesalahan hitung yang memengaruhi hasil akhir.</td>
      <td>Sebagian besar perhitungan belum tepat dan tidak ada kesimpulan.</td>
    </tr>
    <tr>
      <td><strong>Integrasi Teknologi / Rekayasa STEM</strong></td>
      <td>Memanfaatkan grafik/alat digital secara mandiri untuk verifikasi solusi.</td>
      <td>Menggunakan alat bantu/grafik dengan sedikit bimbingan guru.</td>
      <td>Menggunakan alat bantu tetapi belum mengaitkan dengan analisis hasil.</td>
      <td>Belum memanfaatkan alat bantu visual/teknologi yang disediakan.</td>
    </tr>
    <tr>
      <td><strong>Kolaborasi &amp; Komunikasi</strong></td>
      <td>Aktif berdiskusi, menghargai pendapat, presentasi runtut &amp; percaya diri.</td>
      <td>Berperan aktif dalam kelompok, presentasi cukup jelas.</td>
      <td>Partisipasi pasif, hanya mengerjakan sebagian kecil tugas.</td>
      <td>Tidak terlibat aktif dalam diskusi kelompok maupun presentasi.</td>
    </tr>
  </tbody>
</table>
<p class="small" style="margin:2px 0 8px"><strong>Konversi Nilai Kinerja:</strong> \(\text{Nilai} = \dfrac{\text{Total Skor Perolehan}}{16} \times 100\) (Tuntas KKTP apabila Nilai \(\ge 75\)).</p>

<h3 style="font-family:Arial,Helvetica,sans-serif;font-size:10pt;margin:8px 0 4px;color:#1e3a8a">Glosarium Istilah Penting</h3>
<ul style="margin:0 0 8px 18px;padding:0">{$glosHtml}</ul>

<h3 style="font-family:Arial,Helvetica,sans-serif;font-size:10pt;margin:8px 0 4px;color:#1e3a8a">Daftar Pustaka</h3>
<ol style="margin:0 0 6px 18px;padding:0;font-size:9.3pt">
  <li>Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi. (2024). <em>Keputusan Kepala BSKAP tentang Capaian Pembelajaran pada Pendidikan Anak Usia Dini, Jenjang Pendidikan Dasar, dan Jenjang Pendidikan Menengah pada Kurikulum Merdeka</em>. Jakarta: Kemendikbudristek.</li>
  <li>Susanto, D., dkk. (2021). <em>Matematika untuk SMA/SMK Kelas {$kelas}</em>. Jakarta: Pusat Perbukuan, Badan Standar, Kurikulum, dan Asesmen Pendidikan.</li>
  <li>Portal Pembelajaran &amp; Bank Soal Interaktif MathDosman (<code>https://mathdosman.my.id</code>) — Materi, LKPD, dan Simulasi Latihan Matematika SMA.</li>
</ol>
HTML;
}
