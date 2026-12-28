<?php require 'includes/app.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids = array_map('intval', (array)($_POST['gejala'] ?? []));
    if ($ids) {
        $fakta = q('SELECT id,kode,nama FROM gejala WHERE id IN (' . implode(',', $ids) . ') ORDER BY id')->fetchAll();
        $trace = ['fakta' => $fakta, 'hasil' => inferensi($ids)];
        $id = q('INSERT INTO konsultasi (nama, trace) VALUES (?, ?) RETURNING id', [trim($_POST['nama'] ?? '') ?: 'Anonim', json_encode($trace)])->fetchColumn();
        header("Location: riwayat_detail.php?id=$id"); exit;
    }
    $pesan = 'Pilih minimal satu gejala.';
}
atas('Diagnosis'); ?>
<h2>Gejala apa yang dialami anak?</h2>
<?php if ($pesan) echo "<div class=\"alert\">$pesan</div>"; ?>
<form method="post"><?= token() ?>
<p><label>Nama anak (boleh dikosongkan)<br><input type="text" name="nama" maxlength="100"></label></p>
<div class="sym"><?php foreach (q('SELECT * FROM gejala ORDER BY id') as $g)
  echo "<label><input type=\"checkbox\" name=\"gejala[]\" value=\"{$g['id']}\"><span>" . e("{$g['kode']} {$g['nama']}") . '</span></label>'; ?></div>
<p><button class="btn">Proses diagnosis</button></p></form>
<?php bawah();
