<?php
require_once __DIR__ . '/../classes/Criteria.php';
require_once __DIR__ . '/../classes/Alternative.php';
require_once __DIR__ . '/../classes/SAW.php';
require_once __DIR__ . '/../classes/Utils.php';
$c = new Criteria();
$crit = $c->all();

// Pemetaan cepat: pengguna input tingkat kepentingan untuk nama-nama kriteria default.
// Jika kriteria berbeda, admin bisa langsung isi bobot default pada halaman Kriteria.
$defaults = [];
foreach ($crit as $row) $defaults[$row['id']] = 1.0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $weights = [];
    $sum = 0.0;
    foreach ($crit as $row) {
        $val = Utils::toFloat($_POST['w_'.$row['id']]) ?? 0;
        $weights[$row['id']] = max(0, $val);
        $sum += $weights[$row['id']];
    }
    if ($sum > 0) { foreach ($weights as $k=>$v) $weights[$k] = $v / $sum; }
} else {
    $weights = $c->getDefaultWeights();
}

include 'header.php';
?>
<h2>Kebutuhan Penyewa → Bobot SAW</h2>
<div class="card">
  <form method="post">
    <p>Isi tingkat kepentingan (0–9) untuk setiap kriteria sesuai kebutuhan penyewa saat ini. Sistem akan menormalisasi otomatis menjadi bobot SAW.</p>
    <table>
      <thead><tr><th>Kriteria</th><th>Jenis</th><th>Masukkan Kepentingan (0–9)</th></tr></thead>
      <tbody>
        <?php foreach ($crit as $cr): ?>
          <tr>
            <td><?= Utils::h($cr['name']) ?></td>
            <td><?= Utils::h($cr['type']) ?></td>
            <td><input type="number" min="0" max="9" step="1" name="w_<?= Utils::h($cr['id']) ?>" value="1"></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <button class="btn">Hitung Bobot</button>
  </form>
</div>

<?php if (!empty($weights)): ?>
<div class="card">
  <h3>Bobot SAW Terbentuk</h3>
  <table>
    <thead><tr><th>Kriteria</th><th>Bobot</th></tr></thead>
    <tbody>
      <?php foreach ($crit as $cr): ?>
        <tr>
          <td><?= Utils::h($cr['name']) ?></td>
          <td><?= number_format($weights[$cr['id']] ?? 0, 4) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p>Gunakan bobot ini pada perhitungan SAW di halaman <a href="compare.php">Bandingkan SAW &amp; AHP</a> (otomatis terpakai untuk sesi ini).</p>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
