<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Utils.php';

class AlternativeM {
    private $pdo;
    public function __construct() {
        $this->pdo = (new Database())->pdo();
    }

    public function all() {
        return $this->pdo->query("SELECT * FROM alternatives ORDER BY id ASC")->fetchAll();
    }

    public function create($name, $desc) {
        $stmt = $this->pdo->prepare("INSERT INTO alternatives(name, description) VALUES(?,?)");
        $stmt->execute([$name, $desc]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM alternatives WHERE id=?");
        $stmt->execute([$id]);
        $this->pdo->prepare("DELETE FROM alternative_values WHERE alternative_id=?")->execute([$id]);
        $this->pdo->prepare("DELETE FROM pairwise_alternatives WHERE i_alternative_id=? OR j_alternative_id=?")->execute([$id,$id]);
    }

    public function setValue($alt_id, $crit_id, $value) {
        $stmt = $this->pdo->prepare("INSERT INTO alternative_values(alternative_id, criterion_id, value)
            VALUES(?,?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)");
        $stmt->execute([$alt_id, $crit_id, $value]);
    }

    public function valuesMatrix() {
        // returns [alt_id => [crit_id => value]]
        $alts = $this->all();
        $stmt = $this->pdo->query("SELECT * FROM alternative_values");
        $rows = $stmt->fetchAll();
        $mat = [];
        foreach ($alts as $a) $mat[(int)$a['id']] = [];
        foreach ($rows as $r) {
            $mat[(int)$r['alternative_id']][(int)$r['criterion_id']] = floatval($r['value']);
        }
        return $mat;
    }
}
