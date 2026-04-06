<?php
require_once __DIR__ . '/../classes/Criteria.php';
require_once __DIR__ . '/../classes/Alternative.php';
require_once __DIR__ . '/../classes/SAW.php';
require_once __DIR__ . '/../classes/AHP.php';
require_once __DIR__ . '/../classes/Utils.php';

$c = new Criteria();
$a = new AlternativeM();

$types = $c->getTypesMap();
$matrix = $a->valuesMatrix();
$crit = $c->all();
$alts = $a->all();

// Bobot SAW: dari form (optional) atau dari default
$weights = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['use_weights'])) {
    $sum = 0.0;
    foreach ($crit as $cr) {
        $w = Utils::toFloat($_POST['w_'.$cr['id']]) ?? 0;
        $weights[$cr['id']] = max(0, $w);
        $sum += $weights[$cr['id']];
    }
    if ($sum>0) { foreach ($weights as $k=>$v) $weights[$k] = $v/$sum; }
} else {
    $weights = $c->getDefaultWeights();
}

// SAW
$saw = SAW::rank($matrix, $weights, $types);

// AHP
$ahp = (new AHP())->rank();

include 'header.php';
?>
<h2>Hasil Perbandingan SAW &amp; AHP</h2>

<div class="card">
  <h3>Input Bobot SAW Cepat</h3>
  <form method="post" class="inline-form">
    <?php foreach ($crit as $cr): ?>
      <label><?= Utils::h($cr['name']) ?></label>
      <input type="number" step="0.0001" name="w_<?= Utils::h($cr['id']) ?>" value="<?= isset($weights[$cr['id']])? Utils::h($weights[$cr['id']]) : 0 ?>">
    <?php endforeach; ?>
    <button class="btn" name="use_weights">Gunakan Bobot Ini</button>
    <p><small>Nilai akan dinormalisasi otomatis.</small></p>
  </form>
</div>

<div class="grid">
  <div class="card">
    <h3>Ranking SAW</h3>
    <table>
      <thead><tr><th>Peringkat</th><th>Alternatif</th><th>Skor</th></tr></thead>
      <tbody>
        <?php $rank=1; foreach ($saw['scores'] as $aid=>$score): 
          $name = ''; foreach($alts as $al) if ((int)$al['id']===$aid) {$name=$al['name']; break;} ?>
          <tr>
            <td><?= $rank++ ?></td>
            <td><?= Utils::h($name) ?></td>
            <td><?= number_format($score, 4) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card">
    <h3>Ranking AHP</h3>
    <?php if (!empty($ahp['scores'])): ?>
      <p><strong>Rasio Konsistensi (CR) Kriteria:</strong> <?= number_format($ahp['cr_criteria'], 4) ?> <?= ($ahp['cr_criteria']<=0.1? '✅ Layak' : '⚠️ Perlu perbaikan (CR &gt; 0.1)') ?></p>
      <table>
        <thead><tr><th>Peringkat</th><th>Alternatif</th><th>Skor</th></tr></thead>
        <tbody>
          <?php $rank=1; foreach ($ahp['scores'] as $aid=>$score): 
            $name = ''; foreach($alts as $al) if ((int)$al['id']===$aid) {$name=$al['name']; break;} ?>
            <tr>
              <td><?= $rank++ ?></td>
              <td><?= Utils::h($name) ?></td>
              <td><?= number_format($score, 4) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>Belum ada data untuk perhitungan AHP.</p>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <h3>Normalisasi (SAW)</h3>
  <table>
    <thead>
      <tr>
        <th>Alternatif</th>
        <?php foreach ($crit as $cr): ?>
          <th><?= Utils::h($cr['name']) ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($alts as $al): ?>
        <tr>
          <td><?= Utils::h($al['name']) ?></td>
          <?php foreach ($crit as $cr): $r = $saw['normalized'][$al['id']][$cr['id']] ?? 0; ?>
            <td><?= number_format($r, 4) ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
