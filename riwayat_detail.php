<?php require 'includes/app.php';
$k = q('SELECT * FROM konsultasi WHERE id=?', [(int)($_GET['id'] ?? 0)])->fetch();
atas('Hasil');
if (!$k) { echo '<p>Data tidak ditemukan.</p>'; bawah(); exit; }
$t = json_decode($k['trace'], true);
echo '<h2>Hasil diagnosis: ' . e($k['nama']) . '</h2><p>Gejala: ' . e(implode(', ', array_column($t['fakta'], 'nama'))) . '.</p>';
if (array_intersect(array_column($t['fakta'], 'kode'), ['G01','G04','G12','G20','G22','G25','G26','G28','G29']))
    echo '<div class="alert">Ada tanda bahaya. Segera bawa anak ke IGD atau dokter.</div>';
if (!$t['hasil']) echo '<p>Tidak ada aturan yang cocok.</p>';
foreach ($t['hasil'] as $i => $h) {
    echo '<article class="panel"><h3>' . e($h['nama']) . '</h3><div class="big">' . number_format($h['cf'] * 100, 2) . '%</div><p>' . label($h['cf']) . '. ' . e($h['solusi']) . '</p>';
    echo '<details' . ($i ? '' : ' open') . '><summary>Langkah perhitungan</summary><div class="scroll"><table><tr><th>Gejala</th><th>MB</th><th>MD</th><th>MB gabungan</th><th>MD gabungan</th></tr>';
    foreach ($h['langkah'] as $l) echo '<tr><td>' . implode('</td><td>', array_map('e', $l)) . '</td></tr>';
    echo '</table></div><p>CF = MB - MD = ' . round($h['cf'], 4) . '</p></details></article>';
}
bawah();
