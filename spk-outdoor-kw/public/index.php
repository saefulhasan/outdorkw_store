<?php include 'header.php'; ?>
<section>
  <h2>Perbandingan Metode SAW dan AHP</h2>
  <p>Sistem ini membantu <strong>Outdoor KW Store</strong> menentukan <em>paket/alat outdoor terbaik</em> berdasarkan kebutuhan penyewa.
     Anda bisa memasukkan <a href="criteria.php">kriteria</a>, <a href="alternatives.php">alternatif</a>,
     mengisi <a href="pairwise_criteria.php">perbandingan kriteria</a> dan (opsional) <a href="pairwise_alternatives.php">perbandingan alternatif</a> per kriteria,
     lalu melihat hasil ranking di <a href="compare.php">halaman banding</a>.</p>
</section>

<section class="grid">
  <div class="card">
    <h3>Alur Cepat</h3>
    <ol>
      <li>Pastikan kriteria & jenis (<em>benefit/cost</em>) telah benar.</li>
      <li>Masukkan alternatif & nilai numeriknya untuk tiap kriteria.</li>
      <li>Jika ingin bobot dari kebutuhan penyewa → gunakan halaman <a href="renter_needs.php">Kebutuhan Penyewa</a>.</li>
      <li>Isi matriks AHP kriteria; cek rasio konsistensi (CR) &lt; 0.1.</li>
      <li>(Opsional) Isi matriks AHP alternatif per kriteria. Jika tidak, sistem pakai normalisasi nilai.</li>
      <li>Buka <a href="compare.php">Bandingkan SAW &amp; AHP</a> untuk melihat ranking.</li>
    </ol>
  </div>
  <div class="card">
    <h3>Catatan</h3>
    <ul>
      <li><strong>SAW</strong>: normalisasi nilai + penjumlahan terbobot (cost dibalik).</li>
      <li><strong>AHP</strong>: bobot dari perbandingan berpasangan (kriteria &/ alternatif). Konsistensi dihitung otomatis.</li>
      <li>Anda dapat menyimpan <em>default weight</em> di kriteria untuk SAW jika tidak memakai halaman kebutuhan.</li>
    </ul>
  </div>
</section>
<?php include 'footer.php'; ?>
