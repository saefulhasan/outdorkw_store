<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Utils.php';

class Criteria {
    private $pdo;
    public function __construct() {
        $this->pdo = (new Database())->pdo();
    }

    public function all() {
        return $this->pdo->query("SELECT * FROM criteria ORDER BY id ASC")->fetchAll();
    }

    public function getTypesMap() {
        $rows = $this->pdo->query("SELECT id, type FROM criteria")->fetchAll();
        $map = [];
        foreach ($rows as $r) $map[(int)$r['id']] = $r['type'];
        return $map;
    }

    public function getDefaultWeights() {
        $rows = $this->pdo->query("SELECT id, COALESCE(weight_default, 0) AS w FROM criteria ORDER BY id")->fetchAll();
        $sum = 0.0;
        foreach ($rows as $r) $sum += floatval($r['w']);
        $weights = [];
        if ($sum <= 0) {
            // fallback rata
            $n = max(1, count($rows));
            foreach ($rows as $r) $weights[(int)$r['id']] = 1.0/$n;
        } else {
            foreach ($rows as $r) $weights[(int)$r['id']] = floatval($r['w']) / $sum;
        }
        return $weights;
    }

    public function create($name, $type, $unit, $desc, $w_default) {
        $sql = "INSERT INTO criteria(name, type, unit, description, weight_default) VALUES(?,?,?,?,?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$name, $type, $unit, $desc, $w_default]);
    }

    public function update($id, $name, $type, $unit, $desc, $w_default) {
        $sql = "UPDATE criteria SET name=?, type=?, unit=?, description=?, weight_default=? WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$name, $type, $unit, $desc, $w_default, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM criteria WHERE id=?");
        $stmt->execute([$id]);
        $this->pdo->prepare("DELETE FROM pairwise_criteria WHERE i_criterion_id=? OR j_criterion_id=?")->execute([$id,$id]);
        $this->pdo->prepare("DELETE FROM alternative_values WHERE criterion_id=?")->execute([$id]);
        $this->pdo->prepare("DELETE FROM pairwise_alternatives WHERE criterion_id=?")->execute([$id]);
    }
}
