<?php
/**
 * perangkat-ajar/data/registry.php
 * Pusat data & helper Portal Perangkat Ajar Matematika SMA MathDosman.
 * Mendukung 5 jalur (X Wajib, XI Wajib, XI Tingkat Lanjut, XII Wajib, XII Tingkat Lanjut)
 * dan 9 jenis dokumen (CP-TP, ATP, Prota, Promes, KKTP, RPP STEM, LKPD STEM, Asesmen, Kisi-Kisi).
 */

declare(strict_types=1);

require_once __DIR__ . '/rpp_builder.php';

function pa_get_tracks(): array
{
    return [
        'x-wajib' => [
            'id' => 'x-wajib',
            'kelas' => '10',
            'fase' => 'Fase E',
            'jalur' => 'Wajib',
            'label' => 'Kelas X — Matematika Wajib (Fase E)',
            'short' => 'Kelas X Wajib',
            'color' => '#2563eb',
            'jp_per_tahun' => 108,
        ],
        'xi-wajib' => [
            'id' => 'xi-wajib',
            'kelas' => '11',
            'fase' => 'Fase F',
            'jalur' => 'Wajib',
            'label' => 'Kelas XI — Matematika Wajib (Fase F)',
            'short' => 'Kelas XI Wajib',
            'color' => '#0d9488',
            'jp_per_tahun' => 108,
        ],
        'xi-lanjut' => [
            'id' => 'xi-lanjut',
            'kelas' => '11',
            'fase' => 'Fase F+',
            'jalur' => 'Tingkat Lanjut',
            'label' => 'Kelas XI — Matematika Tingkat Lanjut (Fase F+)',
            'short' => 'Kelas XI Tingkat Lanjut',
            'color' => '#7c3aed',
            'jp_per_tahun' => 180,
        ],
        'xii-wajib' => [
            'id' => 'xii-wajib',
            'kelas' => '12',
            'fase' => 'Fase F',
            'jalur' => 'Wajib',
            'label' => 'Kelas XII — Matematika Wajib (Fase F)',
            'short' => 'Kelas XII Wajib',
            'color' => '#d97706',
            'jp_per_tahun' => 96,
        ],
        'xii-lanjut' => [
            'id' => 'xii-lanjut',
            'kelas' => '12',
            'fase' => 'Fase F+',
            'jalur' => 'Tingkat Lanjut',
            'label' => 'Kelas XII — Matematika Tingkat Lanjut (Fase F+)',
            'short' => 'Kelas XII Tingkat Lanjut',
            'color' => '#dc2626',
            'jp_per_tahun' => 160,
        ],
    ];
}

function pa_get_doc_types(): array
{
    return [
        'cp-tp'    => ['label' => 'CP & Penjabaran TP', 'badge' => 'primary', 'icon' => '🎯', 'ti_icon' => 'ti ti-target-arrow'],
        'atp'      => ['label' => 'ATP (Alur Tujuan Pembelajaran)', 'badge' => 'indigo', 'icon' => '🧭', 'ti_icon' => 'ti ti-route'],
        'prota'    => ['label' => 'Program Tahunan (Prota)', 'badge' => 'success', 'icon' => '📅', 'ti_icon' => 'ti ti-calendar-stats'],
        'promes'   => ['label' => 'Program Semester (Promes)', 'badge' => 'teal', 'icon' => '🗓️', 'ti_icon' => 'ti ti-calendar-week'],
        'kktp'     => ['label' => 'KKTP (Kriteria Ketercapaian)', 'badge' => 'info', 'icon' => '📏', 'ti_icon' => 'ti ti-ruler-measure'],
        'rpp-stem' => ['label' => 'RPP / Modul Ajar STEM', 'badge' => 'warning', 'icon' => '📘', 'ti_icon' => 'ti ti-book-2'],
        'asesmen'  => ['label' => 'Asesmen, Kisi-Kisi & Kunci', 'badge' => 'danger', 'icon' => '📝', 'ti_icon' => 'ti ti-file-check'],
    ];
}

function pa_default_profile(): array
{
    return [
        'instansi'       => 'PEMERINTAH PROVINSI / YAYASAN PENDIDIKAN',
        'nama_sekolah'   => 'SMA NEGERI / SWASTA ........................................',
        'alamat_sekolah' => 'Jl. .................................................... Telp. (....) ............ Website: ............',
        'tahun_ajaran'   => '2026/2027',
        'semester'       => 'Ganjil & Genap',
        'nama_guru'      => '...................................................., S.Pd.',
        'nip_guru'       => '....................................................',
        'nama_kepsek'    => '...................................................., M.Pd.',
        'nip_kepsek'     => '....................................................',
        'kota'           => '........................',
        'tanggal'        => 'Juli 2026',
        'logo_kiri'      => '',
        'logo_kanan'     => '',
    ];
}

function pa_load_all_docs(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $docs = [];
    $dataFiles = [
        __DIR__ . '/kelas_x_wajib.php',
        __DIR__ . '/kelas_x_sem1_rpp_asesmen.php',
        __DIR__ . '/kelas_x_sem2_rpp_asesmen.php',
        __DIR__ . '/kelas_xi_wajib.php',
        __DIR__ . '/kelas_xi_lanjut.php',
        __DIR__ . '/kelas_xii_wajib.php',
        __DIR__ . '/kelas_xii_lanjut.php',
    ];
    foreach ($dataFiles as $file) {
        if (is_file($file)) {
            $loaded = require $file;
            if (is_array($loaded)) {
                foreach ($loaded as $doc) {
                    if (!empty($doc['slug'])) {
                        $docs[$doc['slug']] = $doc;
                    }
                }
            }
        }
    }

    $cache = $docs;
    return $docs;
}

function pa_find_doc(string $slug): ?array
{
    $docs = pa_load_all_docs();
    return $docs[$slug] ?? null;
}

function pa_get_latest_docs(int $limit = 6): array
{
    $docs = array_values(pa_load_all_docs());
    usort($docs, static function (array $a, array $b): int {
        $da = (string)($a['updated_at'] ?? '2026-01-01');
        $db = (string)($b['updated_at'] ?? '2026-01-01');
        if ($da !== $db) {
            return strcmp($db, $da);
        }
        return ((int)($a['order'] ?? 99)) <=> ((int)($b['order'] ?? 99));
    });
    return array_slice($docs, 0, $limit);
}

function pa_get_related_bank_soal(array $doc): ?array
{
    $slug = strtolower((string)($doc['slug'] ?? ''));
    $map = [
        'eksponen'              => ['label' => 'Bank Soal Eksponen', 'url' => 'kategori.php?slug=aljabar-fungsi-eksponen'],
        'barisan-deret'         => ['label' => 'Bank Soal Barisan & Deret', 'url' => 'kategori.php?slug=barisan-deret-barisan-dan-deret'],
        'vektor'                => ['label' => 'Bank Soal Vektor', 'url' => 'kategori.php?slug=matriks-vektor-vektor'],
        'trigonometri'          => ['label' => 'Bank Soal Trigonometri', 'url' => 'kategori.php?slug=trigonometri-perbandingan-trigonometri-dasar'],
        'spltv'                 => ['label' => 'Bank Soal SPL', 'url' => 'kategori.php?slug=aljabar-fungsi-sistem-persamaan-linear'],
        'sptldv'                => ['label' => 'Bank Soal Program Linear', 'url' => 'kategori.php?slug=aljabar-fungsi-program-linear'],
        'fungsi-kuadrat'        => ['label' => 'Bank Soal Fungsi Kuadrat', 'url' => 'kategori.php?slug=aljabar-fungsi-fungsi-kuadrat'],
        'statistika-bivariat'   => ['label' => 'Bank Soal Statistika Bivariat', 'url' => 'kategori.php?slug=statistika-peluang-bivariat'],
        'statistika'            => ['label' => 'Bank Soal Statistika Univariat', 'url' => 'kategori.php?slug=statistika-peluang-univariat'],
        'kombinatorika'         => ['label' => 'Bank Soal Peluang', 'url' => 'kategori.php?slug=statistika-peluang-peluang'],
        'distribusi-peluang'    => ['label' => 'Bank Soal Peluang', 'url' => 'kategori.php?slug=statistika-peluang-peluang'],
        'peluang'               => ['label' => 'Bank Soal Peluang', 'url' => 'kategori.php?slug=statistika-peluang-peluang'],
        'komposisi-invers'      => ['label' => 'Bank Soal Komposisi & Invers', 'url' => 'kategori.php?slug=aljabar-fungsi-fungsi-komposisi-dan-fungsi-invers'],
        'lingkaran'             => ['label' => 'Bank Soal Lingkaran', 'url' => 'kategori.php?slug=geometri-pengukuran-lingkaran'],
        'busur-juring'          => ['label' => 'Bank Soal Lingkaran', 'url' => 'kategori.php?slug=geometri-pengukuran-lingkaran'],
        'geometri-analitik'     => ['label' => 'Bank Soal Lingkaran', 'url' => 'kategori.php?slug=geometri-pengukuran-lingkaran'],
        'bilangan-kompleks'     => ['label' => 'Bank Soal Analisis Kompleks', 'url' => 'kategori.php?slug=kalkulus-analisis-kompleks'],
        'polinomial'            => ['label' => 'Bank Soal Polinomial', 'url' => 'kategori.php?slug=aljabar-fungsi-polinomial'],
        'matriks'               => ['label' => 'Bank Soal Matriks', 'url' => 'kategori.php?slug=matriks-vektor-matriks'],
        'transformasi-geometri' => ['label' => 'Bank Soal Transformasi Geometri', 'url' => 'kategori.php?slug=geometri-pengukuran-transformasi-geometri'],
        'limit'                 => ['label' => 'Bank Soal Limit', 'url' => 'kategori.php?slug=kalkulus-limit'],
        'turunan'               => ['label' => 'Bank Soal Turunan', 'url' => 'kategori.php?slug=kalkulus-turunan'],
        'integral'              => ['label' => 'Bank Soal Integral', 'url' => 'kategori.php?slug=kalkulus-integral'],
    ];
    foreach ($map as $needle => $info) {
        if (str_contains($slug, $needle)) {
            return $info;
        }
    }
    return null;
}
