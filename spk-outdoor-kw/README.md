# SPK Outdoor KW — SAW vs AHP (PHP)

**Judul:** Perbandingan Metode SAW dan AHP pada Sistem Pendukung Keputusan Pemilihan Alat Outdoor Terbaik Berdasarkan Kebutuhan Penyewa (Studi Kasus: Outdoor KW Store)

Proyek ini adalah aplikasi PHP sederhana (tanpa framework) untuk membandingkan peringkat alternatif alat/paket outdoor menggunakan dua metode:
- **SAW (Simple Additive Weighting)** — normalisasi nilai dan penjumlahan terbobot.
- **AHP (Analytic Hierarchy Process)** — bobot dari perbandingan berpasangan; konsistensi otomatis.

## Fitur
- CRUD **Kriteria** (tipe benefit/cost, bobot default).
- CRUD **Alternatif** dan input nilai numerik tiap kriteria.
- Form AHP **pairwise kriteria** dan **pairwise alternatif** per kriteria (opsional).
- Halaman **Kebutuhan Penyewa → Bobot** untuk membentuk bobot SAW cepat dari input kepentingan.
- Halaman **Bandingkan** untuk menampilkan ranking SAW & AHP berdampingan + normalisasi SAW dan CR AHP.

## Instalasi Cepat
1. Pastikan PHP 8.x dan MySQL tersedia (Apache/Nginx atau `php -S` untuk dev).
2. Buat database dari file `db.sql`:
   ```sql
   SOURCE /path/ke/db.sql;
   ```
3. Sesuaikan kredensial di `config.php` (DB_HOST/DB_NAME/DB_USER/DB_PASS).
4. Jalankan server lokal dari folder `public`:
   ```bash
   php -S 127.0.0.1:8080 -t public
   ```
5. Buka `http://127.0.0.1:8080`.

## Cara Pakai (Alur)
1. **Kriteria:** cek/ubah kriteria, tipe (benefit/cost), dan bobot default.
2. **Alternatif:** tambah alternatif dan isi nilai numerik untuk setiap kriteria.
3. **AHP Kriteria:** isi matriks perbandingan kriteria → simpan → cek CR pada halaman banding.
4. **AHP Alternatif (Opsional):** pilih sebuah kriteria lalu isi pairwise antar alternatif.
   - Jika tidak diisi, sistem fallback ke bobot lokal berdasarkan normalisasi nilai numerik (seperti SAW) pada kriteria tersebut.
5. **Kebutuhan Penyewa (Opsional):** input kepentingan per kriteria → menghasilkan bobot SAW.
6. **Bandingkan:** lihat peringkat SAW & AHP; cek normalisasi SAW dan CR AHP.

## Metode
### SAW
1. **Normalisasi:**
   - Benefit: \( r_{ij} = \frac{x_{ij}}{\max_i x_{ij}} \)
   - Cost: \( r_{ij} = \frac{\min_i x_{ij}}{x_{ij}} \)
2. **Skor:** \( V_i = \sum_j w_j \cdot r_{ij} \)

### AHP
1. **Bobot Kriteria:** dari matriks perbandingan berpasangan \(A\), bobot w dihitung dengan **rata-rata geometri** (aproksimasi eigenvector).
2. **Konsistensi:** \( \lambda_{\max} \), **CI** = \((\lambda_{\max}-n)/(n-1)\), **CR** = CI/RI (RI tabel Saaty). Batas **CR ≤ 0.1** disarankan.
3. **Bobot Lokal Alternatif:** 
   - Jika pairwise alternatif tersedia untuk kriteria tersebut → gunakan w lokal hasil pairwise.
   - Jika tidak → fallback normalisasi nilai (benefit/cost) kemudian dinormalisasi menjadi distribusi probabilitas.
4. **Skor Global:** \( \text{Skor}_i = \sum_j w^{(kriteria)}_j \cdot w^{(lokal)}_{ij} \)

## Catatan Teknis
- Kode memakai PDO dan prepared statement sederhana.
- File utama berada di folder `public/`. CSS ringan ada di `public/assets/style.css`.
- Anda bebas mengembangkan ke Laravel/CodeIgniter; logika SAW & AHP dipisahkan dalam kelas `classes/SAW.php` dan `classes/AHP.php`.

## Lisensi
MIT — gunakan bebas untuk keperluan akademik/praktis.
