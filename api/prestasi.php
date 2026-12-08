<?php
// GET  : atlet + rekod prestasi bulan ini dan 3 bulan sebelumnya.
// POST : {"aksi":"tambah"|"kemaskini"|"padam", ...}
// Satu rekod = satu bacaan bagi (atlet, acara, bulan). Lajur tarikh menyimpan hari pertama bulan.
require_once __DIR__ . '/_init.php';

perluLogin('admin');

const ACARA_PRESTASI = ['Larian 100m (saat)', 'Lompat Jauh (m)', 'Lompat Tinggi (m)', 'Lontar Peluru (m)'];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $ini = new DateTimeImmutable('first day of this month');
        $sebelum = array_map(fn($n) => $ini->modify("-$n month"), [3, 2, 1]);

        // Hanya atlet berdaftar (yuran pendaftaran telah dibayar), sama seperti kehadiran.
        $atlet = $pdo->query('SELECT a.id, a.nama, ' . SQL_NAMA_PAKEJ . ' AS pakej FROM atlet a ' . SQL_PAKEJ_ATLET
            . ' WHERE ' . SQL_KATEGORI_ATLET . " <> 'belum' ORDER BY a.nama")->fetchAll();
        foreach ($atlet as &$a) {
            $a['id'] = (int)$a['id'];
            $a['pakej'] = normalPakej($a['pakej']);
        }
        unset($a);

        $stmt = $pdo->prepare(
            "SELECT id, atlet_id, acara, DATE_FORMAT(tarikh, '%Y-%m') AS bulan, markah
             FROM prestasi WHERE tarikh BETWEEN ? AND ? AND acara IS NOT NULL"
        );
        $stmt->execute([$sebelum[0]->format('Y-m-d'), $ini->format('Y-m-d')]);
        $rekod = $stmt->fetchAll();
        foreach ($rekod as &$r) {
            $r['id'] = (int)$r['id'];
            $r['atlet_id'] = (int)$r['atlet_id'];
            $r['markah'] = (float)$r['markah'];
        }
        unset($r);

        jawab(200, [
            'success' => true,
            'data' => [
                'bulan_ini' => ['kod' => $ini->format('Y-m'), 'nama' => namaBulan($ini)],
                'bulan_sebelum' => array_map(fn($b) => ['kod' => $b->format('Y-m'), 'nama' => namaBulan($b)], $sebelum),
                'atlet' => $atlet,
                'rekod' => $rekod
            ]
        ]);
    }

    perluKaedah('POST');
    $data = dataJson();
    $aksi = $data['aksi'] ?? '';
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    if ($aksi === 'padam') {
        if (!$id) {
            jawab(422, ['success' => false, 'message' => 'Gagal kemaskini maklumat. ID rekod prestasi tidak sah.']);
        }
        $stmt = $pdo->prepare('DELETE FROM prestasi WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            jawab(404, ['success' => false, 'message' => 'Gagal kemaskini maklumat. Rekod prestasi tidak dijumpai.']);
        }
        jawab(200, ['success' => true, 'message' => 'Rekod prestasi berjaya dipadam.']);
    }

    if ($aksi !== 'tambah' && $aksi !== 'kemaskini') {
        jawab(422, ['success' => false, 'message' => 'Gagal kemaskini maklumat. Tindakan tidak sah.']);
    }

    $atletId = filter_var($data['atlet_id'] ?? null, FILTER_VALIDATE_INT);
    $acara = (string)($data['acara'] ?? '');
    $bulan = (string)($data['bulan'] ?? '');
    $bacaan = filter_var($data['bacaan'] ?? null, FILTER_VALIDATE_FLOAT);

    if (!$atletId || !in_array($acara, ACARA_PRESTASI, true) || !preg_match('/^\d{4}-\d{2}$/', $bulan) || !tarikhSah($bulan . '-01')) {
        jawab(422, ['success' => false, 'message' => 'Gagal kemaskini maklumat. Sila lengkapkan atlet, acara dan bulan.']);
    }
    if ($bulan > date('Y-m')) {
        jawab(422, ['success' => false, 'message' => 'Gagal kemaskini maklumat. Prestasi tidak boleh direkodkan untuk bulan akan datang.']);
    }
    if ($bacaan === false || $bacaan <= 0 || $bacaan >= 1000) {
        jawab(422, ['success' => false, 'message' => 'Gagal kemaskini maklumat. Bacaan mestilah nombor positif (contoh: 13.5).']);
    }
    // Julat bacaan munasabah bagi setiap acara (elak salah taip seperti 10.5 m bagi lompat jauh).
    $julat = ['Larian 100m (saat)' => [9, 40], 'Lompat Jauh (m)' => [0.5, 9], 'Lompat Tinggi (m)' => [0.3, 2.5], 'Lontar Peluru (m)' => [1, 25]];
    [$min, $maks] = $julat[$acara] ?? [0, 1000];
    if ($bacaan < $min || $bacaan > $maks) {
        jawab(422, ['success' => false, 'message' => "Gagal kemaskini maklumat. Bacaan $acara mestilah antara $min hingga $maks."]);
    }
    $tarikh = $bulan . '-01';

    $semakAtlet = $pdo->prepare('SELECT a.id FROM atlet a WHERE a.id = ? AND ' . SQL_KATEGORI_ATLET . " <> 'belum'");
    $semakAtlet->execute([$atletId]);
    if (!$semakAtlet->fetch()) {
        jawab(404, ['success' => false, 'message' => 'Gagal kemaskini maklumat. Atlet tidak dijumpai atau belum berdaftar.']);
    }

    $sedia = $pdo->prepare('SELECT id FROM prestasi WHERE atlet_id = ? AND acara = ? AND tarikh = ?');
    $sedia->execute([$atletId, $acara, $tarikh]);
    $idSedia = $sedia->fetchColumn();

    if ($aksi === 'tambah') {
        // Rekod untuk bulan yang sama dikemaskini, bukan diduplikasi.
        if ($idSedia) {
            $pdo->prepare('UPDATE prestasi SET markah = ? WHERE id = ?')->execute([$bacaan, $idSedia]);
        } else {
            $pdo->prepare('INSERT INTO prestasi (atlet_id, tarikh, acara, markah) VALUES (?, ?, ?, ?)')
                ->execute([$atletId, $tarikh, $acara, $bacaan]);
        }
        jawab(200, ['success' => true, 'message' => 'Rekod prestasi berjaya disimpan!']);
    }

    if (!$id) {
        jawab(422, ['success' => false, 'message' => 'Gagal kemaskini maklumat. ID rekod prestasi tidak sah.']);
    }
    if ($idSedia && (int)$idSedia !== $id) {
        jawab(409, ['success' => false, 'message' => 'Gagal kemaskini maklumat. Rekod untuk atlet, acara dan bulan ini sudah wujud.']);
    }
    $stmt = $pdo->prepare('UPDATE prestasi SET atlet_id = ?, acara = ?, tarikh = ?, markah = ? WHERE id = ?');
    $stmt->execute([$atletId, $acara, $tarikh, $bacaan, $id]);
    if ($stmt->rowCount() === 0) {
        $semak = $pdo->prepare('SELECT id FROM prestasi WHERE id = ?');
        $semak->execute([$id]);
        if (!$semak->fetch()) {
            jawab(404, ['success' => false, 'message' => 'Gagal kemaskini maklumat. Rekod prestasi tidak dijumpai.']);
        }
    }
    jawab(200, ['success' => true, 'message' => 'Rekod prestasi berjaya dikemaskini!']);
} catch (PDOException $e) {
    error_log('AthleteTrack performance error: ' . $e->getMessage());
    jawab(500, ['success' => false, 'message' => 'Rekod prestasi gagal diproses.']);
}
