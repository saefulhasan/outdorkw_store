<?php
require_once __DIR__ . '/../classes/Criteria.php';
require_once __DIR__ . '/../classes/Utils.php';
$c = new Criteria();

// handle create/update/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create'])) {
        $c->create($_POST['name'], $_POST['type'], $_POST['unit'], $_POST['description'], Utils::toFloat($_POST['weight_default']));
        Utils::redirect('criteria.php');
    }
    if (isset($_POST['update'])) {
        $c->update((int)$_POST['id'], $_POST['name'], $_POST['type'], $_POST['unit'], $_POST['description'], Utils::toFloat($_POST['weight_default']));
        Utils::redirect('criteria.php');
    }
}
if (isset($_GET['del'])) { $c->delete((int)$_GET['del']); Utils::redirect('criteria.php'); }

$rows = $c->all();
include 'header.php';
?>
<h2>Kelola Kriteria</h2>

<div class="card">
  <h3>Tambah Kriteria</h3>
  <form method="post">
    <div class="row">
      <label>Nama</label>
      <input name="name" required>
    </div>
    <div class="row">
      <label>Jenis</label>
      <select name="type">
        <option value="benefit">Benefit (semakin besar semakin baik)</option>
        <option value="cost">Cost (semakin kecil semakin baik)</option>
      </select>
    </div>
    <div class="row">
      <label>Satuan</label>
      <input name="unit" placeholder="Rp, L, kg, mm, dll">
    </div>
    <div class="row">
      <label>Deskripsi</label>
      <input name="description">
    </div>
    <div class="row">
      <label>Bobot Default (SAW)</label>
      <input type="number" step="0.0001" name="weight_default" placeholder="mis. 0.2">
    </div>
    <button name="create" class="btn">Simpan</button>
  </form>
</div>

<div class="card">
  <h3>Daftar Kriteria</h3>
  <table>
    <thead><tr><th>ID</th><th>Nama</th><th>Jenis</th><th>Satuan</th><th>Bobot Default</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= Utils::h($r['id']) ?></td>
        <td><?= Utils::h($r['name']) ?></td>
        <td><?= Utils::h($r['type']) ?></td>
        <td><?= Utils::h($r['unit']) ?></td>
        <td><?= Utils::h($r['weight_default']) ?></td>
        <td>
          <details>
            <summary>Edit</summary>
            <form method="post" class="inline-form">
              <input type="hidden" name="id" value="<?= Utils::h($r['id']) ?>">
              <input name="name" value="<?= Utils::h($r['name']) ?>">
              <select name="type">
                <option value="benefit" <?= $r['type']==='benefit'?'selected':'' ?>>benefit</option>
                <option value="cost" <?= $r['type']==='cost'?'selected':'' ?>>cost</option>
              </select>
              <input name="unit" value="<?= Utils::h($r['unit']) ?>">
              <input name="description" value="<?= Utils::h($r['description']) ?>">
              <input type="number" step="0.0001" name="weight_default" value="<?= Utils::h($r['weight_default']) ?>">
              <button name="update" class="btn">Update</button>
              <a class="btn danger" href="?del=<?= Utils::h($r['id']) ?>" onclick="return confirm('Hapus kriteria ini?')">Hapus</a>
            </form>
          </details>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
