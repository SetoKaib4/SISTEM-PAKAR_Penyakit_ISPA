<?php require 'includes/app.php'; atas('Riwayat'); ?>
<h2>Riwayat konsultasi</h2><div class="scroll"><table><tr><th>Waktu</th><th>Nama</th><th>Detail</th></tr>
<?php $rows = q('SELECT id,nama,created_at FROM konsultasi ORDER BY id DESC')->fetchAll();
foreach ($rows as $r) echo '<tr><td>' . e(substr($r['created_at'], 0, 16)) . '</td><td>' . e($r['nama']) . "</td><td><a href=\"riwayat_detail.php?id={$r['id']}\">Lihat</a></td></tr>";
if (!$rows) echo '<tr><td colspan="3">Belum ada konsultasi.</td></tr>'; ?>
</table></div>
<?php bawah();
