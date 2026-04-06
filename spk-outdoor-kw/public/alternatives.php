<?php
require_once __DIR__ . '/../classes/Alternative.php';
require_once __DIR__ . '/../classes/Criteria.php';
require_once __DIR__ . '/../classes/Utils.php';

$a = new AlternativeM();
$c = new Criteria();
$crit = $c->all();
$alts = $a->all();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create'])) {
        $a->create($_POST['name'], $_POST['description']);
        Utils::redirect('alternatives.php');
    }
    if (isset($_POST['setval'])) {
        $a->setValue((int)$_POST['alt_id'], (int)$_POST['crit_id'], Utils::toFloat($_POST['value']));
        Utils::redirect('alternatives.php');
    }
}
if (isset($_GET['del'])) { $a->delete((int)$_GET['del']); Utils::redirect('alternatives.php'); }

$alts = $a->all();
$values = $a->valuesMatrix();
include 'header.php';
?>
<h2>Kelola Alternatif & Nilai</h2>

<div class="card">
  <h3>Tambah Alternatif</h3>
  <form method="post">
    <div class="row"><label>Nama</label><input name="name" required></div>
    <div class="row"><label>Deskripsi</label><input name="description"></div>
    <button class="btn" name="create">Simpan</button>
  </form>
</div>

<div class="card">
  <h3>Daftar Alternatif</h3>
  <table>
    <thead>
      <tr>
        <th>Alternatif</th>
        <?php foreach ($crit as $cr): ?>
          <th><?= Utils::h($cr['name']) ?> (<?= Utils::h($cr['type']) ?><?= $cr['unit']? ", ".Utils::h($cr['unit']) : "" ?>)</th>
        <?php endforeach; ?>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($alts as $alt): ?>
        <tr>
          <td>
            <strong><?= Utils::h($alt['name']) ?></strong><br>
            <small><?= Utils::h($alt['description']) ?></small>
          </td>
          <?php foreach ($crit as $cr): 
            $v = $values[(int)$alt['id']][$cr['id']] ?? ''; ?>
            <td>
              <form method="post" class="inline-form">
                <input type="hidden" name="alt_id" value="<?= Utils::h($alt['id']) ?>">
                <input type="hidden" name="crit_id" value="<?= Utils::h($cr['id']) ?>">
                <input type="number" step="0.0001" name="value" value="<?= Utils::h($v) ?>" placeholder="angka">
                <button class="btn small" name="setval">OK</button>
              </form>
            </td>
          <?php endforeach; ?>
          <td>
            <a class="btn danger" href="?del=<?= Utils::h($alt['id']) ?>" onclick="return confirm('Hapus alternatif ini?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
