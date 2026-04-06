<?php
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utils.php';

$db = new Database();
$pdo = $db->pdo();

$crit = $pdo->query("SELECT * FROM criteria ORDER BY id ASC")->fetchAll();
$alts = $pdo->query("SELECT * FROM alternatives ORDER BY id ASC")->fetchAll();
$m = count($alts);
$opts = Utils::saatyScaleOptions();

$sel = isset($_GET['criterion_id']) ? (int)$_GET['criterion_id'] : ($crit[0]['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sel = (int)$_POST['criterion_id'];
    // hapus dulu baris di kriteria tsb
    $stmt = $pdo->prepare("DELETE FROM pairwise_alternatives WHERE criterion_id=?");
    $stmt->execute([$sel]);
    for ($i=0; $i<$m; $i++) {
        for ($j=$i+1; $j<$m; $j++) {
            $key = "a_{$i}_{$j}";
            if (isset($_POST[$key])) {
                $val = Utils::saatyToFloat($_POST[$key]);
                $ins = $pdo->prepare("INSERT INTO pairwise_alternatives(criterion_id, i_alternative_id, j_alternative_id, value) VALUES(?,?,?,?)");
                $ins->execute([$sel, $alts[$i]['id'], $alts[$j]['id'], $val]);
            }
        }
    }
    Utils::redirect('pairwise_alternatives.php?criterion_id='.$sel);
}

include 'header.php';
?>
<h2>AHP: Perbandingan Alternatif per Kriteria</h2>

<div class="card">
  <form method="get" class="inline-form">
    <label>Pilih Kriteria:</label>
    <select name="criterion_id" onchange="this.form.submit()">
      <?php foreach ($crit as $cr): ?>
        <option value="<?= Utils::h($cr['id']) ?>" <?= $sel==$cr['id']?'selected':''?>><?= Utils::h($cr['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <noscript><button class="btn">Pilih</button></noscript>
  </form>
</div>

<div class="card">
  <form method="post">
    <input type="hidden" name="criterion_id" value="<?= Utils::h($sel) ?>">
    <table>
      <thead>
        <tr>
          <th>Alternatif</th>
          <?php for ($j=0;$j<$m;$j++): ?>
            <th><?= Utils::h($alts[$j]['name']) ?></th>
          <?php endfor; ?>
        </tr>
      </thead>
      <tbody>
        <?php for ($i=0;$i<$m;$i++): ?>
          <tr>
            <th><?= Utils::h($alts[$i]['name']) ?></th>
            <?php for ($j=0;$j<$m;$j++): ?>
              <td>
                <?php if ($i === $j): ?>
                  1
                <?php elseif ($i < $j): 
                  $name = "a_{$i}_{$j}"; ?>
                  <select name="<?= $name ?>">
                    <?php foreach ($opts as $k=>$lab): ?>
                      <option value="<?= Utils::h($k) ?>"><?= Utils::h($lab) ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php else: ?>
                  —
                <?php endif; ?>
              </td>
            <?php endfor; ?>
          </tr>
        <?php endfor; ?>
      </tbody>
    </table>
    <button class="btn">Simpan Matriks</button>
  </form>
  <p><em>Opsional:</em> Jika tidak diisi, sistem akan menggunakan normalisasi nilai numerik (seperti SAW) sebagai bobot lokal alternatif.</p>
</div>

<?php include 'footer.php'; ?>
