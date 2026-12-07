<?php

declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/src/SiswaRepository.php';

$db = new Database();
$repo = new SiswaRepository($db);

$pesan = '';
$error = '';
$editData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'tambah';
    $nis = trim((string) ($_POST['nis'] ?? ''));
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $kelasIdRaw = $_POST['kelas_id'] ?? '';
    $kelasId = $kelasIdRaw !== '' ? (int) $kelasIdRaw : null;

    try {
        if ($aksi === 'tambah') {
            if ($nis === '' || $nama === '') {
                throw new InvalidArgumentException('NIS dan Nama wajib diisi.');
            }
            $repo->create($nis, $nama, $kelasId);
            $pesan = 'Data siswa berhasil ditambahkan.';
        } elseif ($aksi === 'update') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id <= 0 || $nis === '' || $nama === '') {
                throw new InvalidArgumentException('Data pembaruan tidak lengkap.');
            }
            $repo->update($id, $nis, $nama, $kelasId);
            $pesan = 'Data siswa berhasil diperbarui.';
        } elseif ($aksi === 'hapus') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new InvalidArgumentException('ID siswa tidak valid.');
            }
            $repo->delete($id);
            $pesan = 'Data siswa berhasil dihapus.';
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    if ($editId > 0) {
        $editData = $repo->findById($editId);
    }
}

$daftarKelas = $repo->getDaftarKelas();
$daftarSiswa = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 11 - CRUD PDO Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 24px auto; padding: 0 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f4f4f4; }
        .form-row { margin-bottom: 10px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input, select { padding: 6px 8px; width: 100%; max-width: 360px; }
        button { padding: 6px 12px; cursor: pointer; }
        .msg-ok { color: #155724; background: #d4edda; padding: 10px; margin-bottom: 12px; }
        .msg-err { color: #721c24; background: #f8d7da; padding: 10px; margin-bottom: 12px; }
        .inline-form { display: inline; }
    </style>
</head>
<body>
    <h1>Data Siswa (Pertemuan 11 - PDO OOP)</h1>
    <p>Valentina Febyola Kurniawaty (24.24.033026) — Pendidikan Teknologi Informasi, Universitas Muhammadiyah Palangkaraya[span_7](start_span)[span_7](end_span).</p>

    <?php if ($pesan !== ''): ?>
        <div class="msg-ok"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="msg-err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <h2><?= $editData !== null ? 'Edit Data Siswa' : 'Tambah Data Siswa' ?></h2>
    <form method="POST">
        <input type="hidden" name="aksi" value="<?= $editData !== null ? 'update' : 'tambah' ?>">
        <?php if ($editData !== null): ?>
            <input type="hidden" name="id" value="<?= (int) $editData['id'] ?>">
        <?php endif; ?>

        <div class="form-row">
            <label for="nis">NIS</label>
            <input type="text" id="nis" name="nis" required
                   value="<?= htmlspecialchars((string) ($editData['nis'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-row">
            <label for="nama">Nama Siswa</label>
            <input type="text" id="nama" name="nama" required
                   value="<?= htmlspecialchars((string) ($editData['nama'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-row">
            <label for="kelas_id">Kelas</label>
            <select id="kelas_id" name="kelas_id">
                <option value="">-- Pilih Kelas --</option>
                <?php foreach ($daftarKelas as $kelas): ?>
                    <?php
                    $selected = isset($editData['kelas_id']) && (int) $editData['kelas_id'] === (int) $kelas['id']
                        ? 'selected'
                        : '';
                    ?>
                    <option value="<?= (int) $kelas['id'] ?>" <?= $selected ?>>
                        <?= htmlspecialchars((string) $kelas['nama_kelas'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit"><?= $editData !== null ? 'Simpan Perubahan' : 'Tambah Siswa' ?></button>
        <?php if ($editData !== null): ?>
            <a href="index.php">Batal</a>
        <?php endif; ?>
    </form>

    <h2>Daftar Siswa</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($daftarSiswa === []): ?>
                <tr><td colspan="5">Belum ada data siswa.</td></tr>
            <?php else: ?>
                <?php foreach ($daftarSiswa as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars((string) $row['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($row['nama_kelas'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="?edit=<?= (int) $row['id'] ?>">Edit</a>
                            <form class="inline-form" method="POST" onsubmit="return confirm('Hapus data siswa ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
