<?php
session_start();
require __DIR__ . '/../config.php';
$_SESSION['token'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) die('Sesi habis. Muat ulang halaman.');

function e($s) { return htmlspecialchars((string)$s); }
function token() { return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'; }
function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }

function atas($judul, $base = '') { ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul) ?> - Napas</title>
<link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&family=Young+Serif&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>style.css"></head><body>
<nav class="w"><b>Napas</b><a href="<?= $base ?>index.php">Beranda</a><a href="<?= $base ?>diagnosis.php">Diagnosis</a><a href="<?= $base ?>riwayat.php">Riwayat</a><a href="<?= $base ?>admin/index.php">Admin</a></nav><main class="w">
<?php }
function bawah() { echo '</main><footer class="w">Proyek pembelajaran sistem pakar. Bukan pengganti pemeriksaan dokter.</footer></body></html>'; }

/* Forward chaining: gejala terpilih = fakta; tiap aturan yang cocok digabung dengan CF */
function inferensi(array $ids) {
    $hasil = [];
    $rows = q('SELECT a.mb, a.md, p.kode pk, p.nama penyakit, p.solusi, g.id gid, g.kode gk, g.nama gejala
               FROM aturan a JOIN penyakit p ON p.id=a.penyakit_id JOIN gejala g ON g.id=a.gejala_id ORDER BY p.id, g.id')->fetchAll();
    foreach ($rows as $r) {
        if (!in_array((int)$r['gid'], $ids, true)) continue;
        $h = &$hasil[$r['pk']];
        $h ??= ['nama' => $r['penyakit'], 'solusi' => $r['solusi'], 'mb' => 0, 'md' => 0, 'langkah' => []];
        $h['mb'] += $r['mb'] * (1 - $h['mb']);
        $h['md'] += $r['md'] * (1 - $h['md']);
        $h['cf'] = $h['mb'] - $h['md'];
        $h['langkah'][] = [$r['gk'] . ' ' . $r['gejala'], (float)$r['mb'], (float)$r['md'], round($h['mb'], 4), round($h['md'], 4)];
        unset($h);
    }
    usort($hasil, fn($a, $b) => $b['cf'] <=> $a['cf']);
    return $hasil;
}
function label($cf) { return $cf >= .9 ? 'Pasti' : ($cf >= .7 ? 'Hampir pasti' : ($cf >= .5 ? 'Kemungkinan besar' : ($cf >= .3 ? 'Mungkin' : 'Tidak ada'))); }

/* CRUD sederhana untuk halaman admin. $kolom: nama => [label, tipe/pilihan] */
function crud($judul, $tabel, array $kolom) {
    atas($judul, '../');
    $pesan = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if (isset($_POST['hapus'])) q("DELETE FROM $tabel WHERE id=?", [(int)$_POST['hapus']]);
            else {
                $v = []; foreach ($kolom as $k => $_) $v[] = trim($_POST[$k] ?? '');
                $n = array_keys($kolom);
                if (!empty($_POST['id'])) q("UPDATE $tabel SET " . implode(',', array_map(fn($k) => "$k=?", $n)) . ' WHERE id=?', [...$v, (int)$_POST['id']]);
                else q("INSERT INTO $tabel (" . implode(',', $n) . ') VALUES (' . implode(',', array_fill(0, count($n), '?')) . ')', $v);
            }
            $pesan = 'Perubahan tersimpan.';
        } catch (PDOException $x) { $pesan = 'Gagal: data ganda, kosong, atau di luar rentang 0 sampai 1.'; }
    }
    $edit = q("SELECT * FROM $tabel WHERE id=?", [(int)($_GET['edit'] ?? 0)])->fetch() ?: [];
    echo '<p><a href="index.php">Penyakit</a> | <a href="gejala.php">Gejala</a> | <a href="aturan.php">Aturan</a></p><h2>' . e($judul) . '</h2>';
    if ($pesan) echo '<div class="alert">' . e($pesan) . '</div>';
    echo '<form method="post" action="?" class="panel">' . token() . '<input type="hidden" name="id" value="' . e($edit['id'] ?? '') . '">';
    foreach ($kolom as $k => [$lb, $tipe]) {
        $isi = $edit[$k] ?? '';
        echo "<p><label>$lb<br>";
        if (is_array($tipe)) { echo "<select name=\"$k\">"; foreach ($tipe as $id => $t) echo "<option value=\"$id\"" . ($id == $isi ? ' selected' : '') . '>' . e($t) . '</option>'; echo '</select>'; }
        elseif ($tipe === 'area') echo "<textarea name=\"$k\" rows=\"3\">" . e($isi) . '</textarea>';
        else echo "<input type=\"$tipe\" name=\"$k\" value=\"" . e($isi) . '" required' . ($tipe === 'number' ? ' min="0" max="1" step="0.01"' : '') . '>';
        echo '</label></p>';
    }
    echo '<button class="btn">' . ($edit ? 'Simpan' : 'Tambah') . '</button></form><div class="scroll"><table><tr>';
    foreach ($kolom as [$lb]) echo "<th>$lb</th>";
    echo '<th>Aksi</th></tr>';
    foreach (q("SELECT * FROM $tabel ORDER BY id") as $r) {
        echo '<tr>'; foreach ($kolom as $k => [, $t]) echo '<td>' . e(is_array($t) ? $t[$r[$k]] : $r[$k]) . '</td>';
        echo "<td><a href=\"?edit={$r['id']}\">Edit</a> <form method=\"post\" action=\"?\" onsubmit=\"return confirm('Hapus data ini?')\">" . token() . "<button name=\"hapus\" value=\"{$r['id']}\">Hapus</button></form></td></tr>";
    }
    echo '</table></div>'; bawah();
}
