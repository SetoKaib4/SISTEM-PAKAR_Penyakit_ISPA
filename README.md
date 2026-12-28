# Sistem Pakar Diagnosis Penyakit ISPA pada Anak

Aplikasi web **PHP (prosedural) + PostgreSQL** untuk mendiagnosis Infeksi Saluran Pernapasan Akut (ISPA) pada anak di bawah 10 tahun dengan **Forward Chaining** dan **Certainty Factor (CF)**. Pengguna memilih gejala, sistem menghitung tingkat keyakinan, lalu menampilkan kandidat penyakit dari yang paling mungkin.

> Basis pengetahuan mengacu pada C. D. P. Putra, *Sistem Pakar Diagnosa Penyakit ISPA Menggunakan Metode Certainty Factor Berbasis Web*, JATI Vol. 1 No. 1, Maret 2017. Struktur aplikasi mengacu pada sistem pakar penyakit tanaman cabai.

## Fitur

- **Form pilihan gejala** berisi 31 gejala.
- **Forward chaining dan Certainty Factor** dengan langkah perhitungan yang bisa dilihat.
- **Kandidat berperingkat** dari CF tertinggi disertai label keyakinan.
- **Peringatan tanda bahaya** agar anak segera dibawa ke IGD.
- **Riwayat konsultasi** tersimpan sebagai JSONB (`konsultasi.trace`).
- **Admin CRUD** untuk penyakit, gejala, dan aturan (belum memakai login).

## Struktur Folder

```text
spk-ispa/
├── config.php             # Koneksi PDO PostgreSQL (dbname=spk_ispa)
├── database.sql           # Skema tabel + data awal
├── style.css              # Tampilan
├── index.php              # Beranda
├── diagnosis.php          # Form gejala, menjalankan inferensi, menyimpan riwayat
├── riwayat.php            # Daftar riwayat
├── riwayat_detail.php     # Hasil dan langkah perhitungan
├── includes/
│   └── app.php            # Layout, mesin inferensi, dan CRUD
├── admin/
│   ├── index.php          # Kelola penyakit
│   ├── gejala.php         # Kelola gejala
│   └── aturan.php         # Kelola aturan
└── README.md
```

## Cara Install di XAMPP (Windows)

1. Pasang XAMPP (PHP 8 ke atas) dan PostgreSQL beserta pgAdmin. PostgreSQL dipasang terpisah.
2. Di `php.ini`, aktifkan `extension=pdo_pgsql` dan `extension=pgsql`.
3. Letakkan folder `spk-ispa` di `htdocs`, lalu jalankan **Apache**.
4. Di pgAdmin, buat database `spk_ispa`.
5. Buka **Query Tool** pada database itu, muat `database.sql`, lalu jalankan. Perhatian: skrip ini menghapus dan membuat ulang tabel.
6. Sesuaikan password database di `config.php`.
7. Buka `http://localhost/spk-ispa/`. Admin: `http://localhost/spk-ispa/admin/index.php`

## Basis Pengetahuan (Data Awal)

### Penyakit

| Kode | Penyakit |
| ---- | -------- |
| P1 | Croup |
| P2 | Sinusitis akut |
| P3 | Pertusis (batuk rejan) |
| P4 | Bronkitis |
| P5 | Pneumonia |
| P6 | Epiglotitis |
| P7 | Bronkospasme |
| P8 | Apnea tidur |
| P9 | Stenosis subglotik |

### Gejala

| Kode | Gejala |
| ---- | ------ |
| G01 | Kesulitan bernapas |
| G02 | Suara serak |
| G03 | Batuk menggonggong yang keras |
| G04 | Suara kasar bernada tinggi saat menghirup napas |
| G05 | Mudah merasa kesal |
| G06 | Tidak selera makan |
| G07 | Bernapas melalui mulut |
| G08 | Suara terdengar sengau |
| G09 | Lendir kuning atau hijau dari hidung |
| G10 | Mengeluarkan bunyi saat bernapas |
| G11 | Muntah akibat rejan yang parah |
| G12 | Tubuh memerah dan membiru (sianosis) |
| G13 | Batuk berlangsung 5 hari atau lebih |
| G14 | Keluar dahak bening, kuning, hijau, atau putih |
| G15 | Dada sakit atau nyeri saat batuk |
| G16 | Demam |
| G17 | Hidung tersumbat |
| G18 | Perut sakit saat batuk |
| G19 | Tidak nafsu makan hingga dehidrasi |
| G20 | Ngiler |
| G21 | Nyeri tenggorokan |
| G22 | Gangguan menelan |
| G23 | Mengi (bunyi seperti siulan saat bernapas) |
| G24 | Batuk kering, lendir bronkial sulit hilang |
| G25 | Hipoksia (kekurangan oksigen, kulit membiru) |
| G26 | Jeda napas 20 detik atau lebih |
| G27 | Napas terengah-engah |
| G28 | Tersedak |
| G29 | Detak jantung lambat |
| G30 | Dispnea (sesak saat aktivitas atau istirahat) |
| G31 | Pneumonitis berulang |

### Aturan

| Aturan | Penyakit | Gejala | MB | MD |
| ------ | -------- | ------ | -- | -- |
| R1 | Croup | G01 | 0.60 | 0.07 |
| R2 | Croup | G02 | 0.50 | 0.06 |
| R3 | Croup | G03 | 0.60 | 0.04 |
| R4 | Croup | G04 | 0.80 | 0.10 |
| R5 | Sinusitis akut | G05 | 0.50 | 0.10 |
| R6 | Sinusitis akut | G06 | 0.40 | 0.09 |
| R7 | Sinusitis akut | G07 | 0.70 | 0.03 |
| R8 | Sinusitis akut | G08 | 0.60 | 0.04 |
| R9 | Sinusitis akut | G09 | 0.90 | 0.01 |
| R10 | Pertusis (batuk rejan) | G01 | 0.70 | 0.06 |
| R11 | Pertusis (batuk rejan) | G10 | 0.50 | 0.09 |
| R12 | Pertusis (batuk rejan) | G11 | 0.80 | 0.05 |
| R13 | Pertusis (batuk rejan) | G12 | 0.70 | 0.10 |
| R14 | Pertusis (batuk rejan) | G16 | 0.50 | 0.08 |
| R15 | Bronkitis | G13 | 0.70 | 0.08 |
| R16 | Bronkitis | G14 | 0.80 | 0.05 |
| R17 | Bronkitis | G15 | 0.80 | 0.07 |
| R18 | Bronkitis | G16 | 0.50 | 0.09 |
| R19 | Pneumonia | G13 | 0.60 | 0.08 |
| R20 | Pneumonia | G16 | 0.50 | 0.10 |
| R21 | Pneumonia | G17 | 0.50 | 0.09 |
| R22 | Pneumonia | G01 | 0.80 | 0.07 |
| R23 | Pneumonia | G18 | 0.70 | 0.07 |
| R24 | Pneumonia | G19 | 0.60 | 0.09 |
| R25 | Epiglotitis | G20 | 0.40 | 0.10 |
| R26 | Epiglotitis | G21 | 0.80 | 0.06 |
| R27 | Epiglotitis | G22 | 0.70 | 0.08 |
| R28 | Epiglotitis | G04 | 0.50 | 0.09 |
| R29 | Epiglotitis | G02 | 0.50 | 0.10 |
| R30 | Epiglotitis | G16 | 0.60 | 0.09 |
| R31 | Epiglotitis | G12 | 0.60 | 0.10 |
| R32 | Bronkospasme | G23 | 0.60 | 0.09 |
| R33 | Bronkospasme | G01 | 0.80 | 0.04 |
| R34 | Bronkospasme | G24 | 0.50 | 0.08 |
| R35 | Bronkospasme | G15 | 0.60 | 0.05 |
| R36 | Bronkospasme | G25 | 0.70 | 0.10 |
| R37 | Apnea tidur | G26 | 0.90 | 0.04 |
| R38 | Apnea tidur | G27 | 0.70 | 0.08 |
| R39 | Apnea tidur | G28 | 0.50 | 0.09 |
| R40 | Apnea tidur | G12 | 0.60 | 0.07 |
| R41 | Apnea tidur | G29 | 0.70 | 0.10 |
| R42 | Stenosis subglotik | G30 | 0.80 | 0.07 |
| R43 | Stenosis subglotik | G04 | 0.60 | 0.09 |
| R44 | Stenosis subglotik | G02 | 0.50 | 0.08 |
| R45 | Stenosis subglotik | G13 | 0.50 | 0.08 |
| R46 | Stenosis subglotik | G31 | 0.60 | 0.10 |
| R47 | Stenosis subglotik | G12 | 0.70 | 0.09 |

## Cara Kerja

1. **Fakta awal**: gejala yang dicentang.
2. **Evaluasi aturan**: setiap aturan (satu gejala ke satu penyakit) yang cocok dengan fakta akan dipakai.
3. **Kombinasi**: `MB = MB1 + MB2 x (1 - MB1)` dan `MD = MD1 + MD2 x (1 - MD1)`.
4. **Keyakinan**: `CF = MB - MD`.
5. **Peringkat**: diurutkan dari CF tertinggi.

| CF | Label |
| -- | ----- |
| >= 0,90 | Pasti |
| >= 0,70 | Hampir pasti |
| >= 0,50 | Kemungkinan besar |
| >= 0,30 | Mungkin |
| < 0,30 | Tidak ada |

## Contoh Uji

| No | Gejala Dipilih | Hasil Teratas |
| -- | -------------- | ------------- |
| a | G05 + G09 | Sinusitis akut 84,10% |
| b | G01 + G04 | Bronkospasme 76,00%, dari 6 kandidat |
| c | G11 + G12 | Pertusis (batuk rejan) 79,50%, dari 4 kandidat |
| d | G13 + G15 | Bronkitis 79,56%, dari 4 kandidat |

## Catatan terhadap Jurnal

- Kode P9 (Stenosis subglotik) adalah penyesuaian karena tabel penyakit dan tabel aturan di jurnal tidak konsisten.
- Hitungan manual Case 1 di jurnal (0,76) memakai MD G09 = 0,1, padahal Tabel 5 mencantumkan 0,01. Hasil yang benar 0,841.
- Teks solusi penyakit dan peringatan tanda bahaya bukan dari jurnal.
- Beberapa nama gejala dan penyakit diringkas.

## Disclaimer

Proyek ini untuk pembelajaran. Hasil sistem **bukan diagnosis medis**. Untuk kepastian diagnosis dan pengobatan, periksakan anak ke dokter.