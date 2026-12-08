<?php
// GET ?atlet_id=N : cadangan acara paling menonjol bagi seorang atlet (machine learning asas: linear regression).
//  1. Belajar  : daripada atlet lain, cari hubungan umur -> bacaan bagi setiap acara.
//  2. Banding  : bacaan atlet dibandingkan dengan jangkaan bagi umurnya (dalam peratus).
//  3. Cadang   : acara yang mengatasi paling ramai atlet lain selepas umur diambil kira.
// Baca sahaja: tiada data disimpan. Model dikira semula setiap kali supaya sentiasa ikut data terkini.
require_once __DIR__ . '/_init.php';

perluKaedah('GET');
perluLogin('admin');

const ACARA_AI = ['Larian 100m (saat)', 'Lompat Jauh (m)', 'Lompat Tinggi (m)', 'Lontar Peluru (m)'];
const MIN_ATLET = 10;        // bilangan minimum atlet lain untuk melatih model satu acara
const MIN_MENONJOL = 75;     // acara dikira menonjol jika mengatasi sekurang-kurangnya 75% atlet lain
const UMUR_MATANG = 18.0;    // selepas umur ini, prestasi tidak lagi dijangka meningkat kerana pembesaran

// Garis lurus terbaik (least squares) bagi titik [umur, bacaan]. Pulangkan [pintasan, kecerunan] atau null.
function latihRegresi(array $titik): ?array {
    $n = count($titik);
    $purataX = array_sum(array_column($titik, 0)) / $n;
    $purataY = array_sum(array_column($titik, 1)) / $n;
    $atas = $bawah = 0.0;
    foreach ($titik as [$x, $y]) {
        $atas += ($x - $purataX) * ($y - $purataY);
        $bawah += ($x - $purataX) ** 2;
    }
    if ($bawah < 1e-9) {
        return null;
    }
    $kecerunan = $atas / $bawah;
    return [$purataY - $kecerunan * $purataX, $kecerunan];
}

$atletId = filter_var($_GET['atlet_id'] ?? null, FILTER_VALIDATE_INT);
if (!$atletId) {
    jawab(422, ['success' => false, 'message' => 'ID atlet tidak sah.']);
}

try {
    // Tahap atlet = purata bacaan bulan ini dan 3 bulan sebelumnya, supaya satu bacaan luar biasa tidak menentukan cadangan.
    $ini = new DateTimeImmutable('first day of this month');
    $stmt = $pdo->prepare(
        'SELECT p.atlet_id, p.acara, AVG(p.markah) AS bacaan, a.tarikh_lahir
         FROM prestasi p JOIN atlet a ON a.id = p.atlet_id
         WHERE p.tarikh BETWEEN ? AND ? AND p.markah > 0 AND a.tarikh_lahir IS NOT NULL AND ' . SQL_KATEGORI_ATLET . " <> 'belum'
         GROUP BY p.atlet_id, p.acara, a.tarikh_lahir"
    );
    $stmt->execute([$ini->modify('-3 month')->format('Y-m-d'), $ini->format('Y-m-d')]);

    $data = [];
    $umur = [];
    foreach ($stmt->fetchAll() as $r) {
        $id = (int)$r['atlet_id'];
        $umur[$id] = (new DateTimeImmutable($r['tarikh_lahir']))->diff(new DateTimeImmutable('today'))->days / 365.25;
        $data[$r['acara']][$id] = [min($umur[$id], UMUR_MATANG), (float)$r['bacaan']];
    }

    $hasil = [];
    foreach (ACARA_AI as $acara) {
        $semua = $data[$acara] ?? [];
        if (!isset($semua[$atletId])) {
            continue;
        }
        // Atlet yang dinilai tidak digunakan untuk melatih model, supaya bacaannya sendiri tidak mengubah jangkaan.
        $lain = $semua;
        unset($lain[$atletId]);
        $model = count($lain) >= MIN_ATLET ? latihRegresi($lain) : null;
        if (!$model) {
            continue;
        }
        [$umurAtlet, $bacaan] = $semua[$atletId];
        $jangkaan = $model[0] + $model[1] * $umurAtlet;
        if ($jangkaan <= 0) {
            continue;
        }
        // Positif = lebih baik daripada jangkaan (bagi larian, masa lebih rendah adalah lebih baik).
        $arah = $acara === 'Larian 100m (saat)' ? -1 : 1;
        $beza = $arah * ($bacaan / $jangkaan - 1) * 100;

        $diatasi = $dikira = 0;
        $kuasaDua = 0.0;
        foreach ($lain as [$u, $b]) {
            $j = $model[0] + $model[1] * $u;
            if ($j <= 0) {
                continue;
            }
            $bezaLain = $arah * ($b / $j - 1) * 100;
            $kuasaDua += $bezaLain ** 2;
            $dikira++;
            $diatasi += $beza > $bezaLain ? 1 : 0;
        }
        if ($dikira < MIN_ATLET) {
            continue;
        }
        $hasil[] = [
            'acara' => $acara,
            'bacaan' => round($bacaan, 2),
            'jangkaan' => round($jangkaan, 2),
            'beza' => round($beza, 1),
            'diatasi' => $diatasi,
            'jumlah' => $dikira,
            'peratus' => (int)round($diatasi / $dikira * 100),
            'skor' => $beza / max(sqrt($kuasaDua / $dikira), 1e-9) // pemutus jika dua acara sama peratus
        ];
    }

    usort($hasil, fn($x, $y) => [$y['peratus'], $y['skor']] <=> [$x['peratus'], $x['skor']]);
    $cukup = count($hasil) >= 2;
    $menonjol = $cukup && $hasil[0]['peratus'] >= MIN_MENONJOL && $hasil[0]['beza'] > 0;
    $sebaya = isset($umur[$atletId])
        ? count(array_filter($umur, fn($u, $id) => $id !== $atletId && abs($u - $umur[$atletId]) <= 2, ARRAY_FILTER_USE_BOTH))
        : 0;

    jawab(200, ['success' => true, 'data' => [
        'cukup_data' => $cukup,
        'cadangan' => $menonjol ? $hasil[0]['acara'] : null,
        'umur' => isset($umur[$atletId]) ? (int)floor($umur[$atletId]) : null,
        'sebaya' => $sebaya,
        'acara' => array_map(function ($h) { unset($h['skor']); return $h; }, $hasil)
    ]]);
} catch (PDOException $e) {
    error_log('AthleteTrack event suggestion error: ' . $e->getMessage());
    jawab(500, ['success' => false, 'message' => 'Cadangan acara gagal dikira.']);
}
