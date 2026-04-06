<?php
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utils.php';

$db = new Database();
$pdo = $db->pdo();

$crit = $pdo->query("SELECT * FROM criteria ORDER BY id ASC")->fetchAll();
$n = count($crit);
$opts = Utils::saatyScaleOptions();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Bersihkan tabel lalu simpan ulang (hanya simpan atas segitiga)
    $pdo->exec("TRUNCATE TABLE pairwise_criteria");
    for ($i=0; $i<$n; $i++) {
        for ($j=$i+1; $j<$n; $j++) {
            $key = "c_{$i}_{$j}";
            if (isset($_POST[$key])) {
                $val = Utils::saatyToFloat($_POST[$key]);
                $stmt = $pdo->prepare("INSERT INTO pairwise_criteria(i_criterion_id, j_criterion_id, value) VALUES(?,?,?)");
                $stmt->execute([$crit[$i]['id'], $crit[$j]['id'], $val]);
            }
        }
    }
    Utils::redirect('pairwise_criteria.php');
}

include 'header.php';
?>
<h2>AHP: Perbandingan Berpasangan Kriteria</h2>
<div class="card">
  <form method="post">
    <table>
      <thead>
        <tr>
          <th>Kriteria</th>
          <?php for ($j=0;$j<$n;$j++): ?>
            <th><?= Utils::h($crit[$j]['name']) ?></th>
          <?php endfor; ?>
        </tr>
      </thead>
      <tbody>
        <?php for ($i=0;$i<$n;$i++): ?>
          <tr>
            <th><?= Utils::h($crit[$i]['name']) ?></th>
            <?php for ($j=0;$j<$n;$j++): ?>
              <td>
                <?php if ($i === $j): ?>
                  1
                <?php elseif ($i < $j): 
                  $name = "c_{$i}_{$j}"; ?>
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
  <p><em>Catatan:</em> Hanya segitiga atas yang diisi. Elemen sebaliknya terisi otomatis sebagai kebalikan.</p>
</div>

<?php include 'footer.php'; ?>
