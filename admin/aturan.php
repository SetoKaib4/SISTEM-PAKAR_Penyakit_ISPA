<?php require '../includes/app.php';
$p = q('SELECT id,nama FROM penyakit ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR);
$g = q("SELECT id, kode || ' ' || nama FROM gejala ORDER BY id")->fetchAll(PDO::FETCH_KEY_PAIR);
crud('Aturan', 'aturan', ['penyakit_id' => ['Penyakit',$p], 'gejala_id' => ['Gejala',$g], 'mb' => ['MB','number'], 'md' => ['MD','number']]);
