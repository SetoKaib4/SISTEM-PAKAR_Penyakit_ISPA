<?php require 'includes/app.php'; atas('Beranda'); ?>
<h1>Kenali gangguan napas anak lebih awal</h1>
<p>Sistem pakar ISPA anak dengan Forward Chaining dan Certainty Factor.</p>
<p><a class="btn" href="diagnosis.php">Mulai diagnosis</a></p>
<div class="alert">Sulit bernapas, bibir membiru, napas berhenti, atau tidak bisa menelan? Segera ke IGD.</div>
<h2>Penyakit yang dikenali</h2><div class="scroll"><table><tr><th>Kode</th><th>Penyakit</th><th>Jumlah gejala</th></tr>
<?php foreach (q('SELECT p.kode,p.nama,count(a.id) n FROM penyakit p LEFT JOIN aturan a ON a.penyakit_id=p.id GROUP BY p.id ORDER BY p.id') as $r)
  echo '<tr><td>' . e($r['kode']) . '</td><td>' . e($r['nama']) . "</td><td>{$r['n']}</td></tr>"; ?>
</table></div>
<?php bawah();
