<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Utils.php';

class AHP {
    private $pdo;
    public function __construct() {
        $this->pdo = (new Database())->pdo();
    }

    // Ambil matriks perbandingan berpasangan untuk KRITERIA
    public function getCriteriaMatrix() {
        $crit = $this->pdo->query("SELECT id FROM criteria ORDER BY id ASC")->fetchAll();
        $ids = array_map(fn($r)=>(int)$r['id'], $crit);
        $n = count($ids);
        if ($n === 0) return [[],[]];
        $A = array_fill(0, $n, array_fill(0, $n, 1.0));
        // load pairwise values (i,j,val) meaning i dibanding j
        $pairs = $this->pdo->query("SELECT i_criterion_id, j_criterion_id, value FROM pairwise_criteria")->fetchAll();
        $index = array_flip($ids);
        foreach ($pairs as $p) {
            $i = $index[(int)$p['i_criterion_id']];
            $j = $index[(int)$p['j_criterion_id']];
            $v = floatval($p['value']);
            if ($i === $j) continue;
            $A[$i][$j] = $v;
            $A[$j][$i] = 1.0 / max($v, 1e-12);
        }
        return [$ids, $A];
    }

    // Ambil matriks perbandingan berpasangan untuk ALTERNATIF pada satu kriteria
    public function getAlternativeMatrixForCriterion($criterion_id) {
        $alts = $this->pdo->query("SELECT id FROM alternatives ORDER BY id ASC")->fetchAll();
        $aids = array_map(fn($r)=>(int)$r['id'], $alts);
        $m = count($aids);
        if ($m === 0) return [[],[]];
        $A = array_fill(0, $m, array_fill(0, $m, 1.0));
        $stmt = $this->pdo->prepare("SELECT i_alternative_id, j_alternative_id, value FROM pairwise_alternatives WHERE criterion_id=?");
        $stmt->execute([$criterion_id]);
        $pairs = $stmt->fetchAll();
        $index = array_flip($aids);
        foreach ($pairs as $p) {
            $i = $index[(int)$p['i_alternative_id']];
            $j = $index[(int)$p['j_alternative_id']];
            $v = floatval($p['value']);
            if ($i === $j) continue;
            $A[$i][$j] = $v;
            $A[$j][$i] = 1.0 / max($v, 1e-12);
        }
        return [$aids, $A];
    }

    // Hitung vektor bobot (eigenvector) dengan metode rata-rata geometri
    public static function weightsFromPairwise($A) {
        $n = count($A);
        if ($n === 0) return [[], 0, 0, 0];
        $geom = array_fill(0, $n, 1.0);
        for ($i=0; $i<$n; $i++) {
            $prod = 1.0;
            for ($j=0; $j<$n; $j++) $prod *= max($A[$i][$j], 1e-12);
            $geom[$i] = pow($prod, 1.0/$n);
        }
        $sum = array_sum($geom);
        $w = array_map(fn($x)=>$x/$sum, $geom);
        // hitung lambda_max, CI, CR
        $Aw = array_fill(0, $n, 0.0);
        for ($i=0; $i<$n; $i++) {
            for ($j=0; $j<$n; $j++) $Aw[$i] += $A[$i][$j] * $w[$j];
        }
        $lam = 0.0;
        for ($i=0; $i<$n; $i++) $lam += $Aw[$i] / max($w[$i], 1e-12);
        $lam /= $n;
        $CI = ($n>1) ? ($lam - $n)/($n-1) : 0;
        $RI_table = [
            1=>0.00, 2=>0.00, 3=>0.58, 4=>0.90, 5=>1.12, 6=>1.24, 7=>1.32, 8=>1.41, 9=>1.45, 10=>1.49
        ];
        $RI = $RI_table[$n] ?? 1.49;
        $CR = ($RI>0) ? $CI/$RI : 0;
        return [$w, $lam, $CI, $CR];
    }

    // Ranking AHP penuh (menggunakan pairwise alternatif jika tersedia; jika tidak maka fallback normalisasi nilai)
    public function rank() {
        // 1) Bobot kriteria
        [$critIds, $Acrit] = $this->getCriteriaMatrix();
        if (count($critIds) === 0) return ['scores'=>[], 'cr_criteria'=>null];
        [$wcrit, $lam, $CI, $CR] = self::weightsFromPairwise($Acrit);

        // 2) Bobot lokal alternatif per kriteria
        $alts = $this->pdo->query("SELECT id FROM alternatives ORDER BY id ASC")->fetchAll();
        $altIds = array_map(fn($r)=>(int)$r['id'], $alts);
        $M = count($altIds);
        $local = []; // [crit_id => [alt_id => weight]]
        foreach ($critIds as $idx=>$cid) {
            [$aids, $Aalt] = $this->getAlternativeMatrixForCriterion($cid);
            if (count($aids) === $M && $this->hasNonUnit($Aalt)) {
                [$walt] = self::weightsFromPairwise($Aalt);
                $local[$cid] = array_combine($aids, $walt);
            } else {
                // fallback: gunakan normalisasi seperti SAW berdasarkan nilai numerik
                $local[$cid] = $this->fallbackLocalWeights($cid, $altIds);
            }
        }

        // 3) Skor global
        $scores = array_fill_keys($altIds, 0.0);
        foreach ($critIds as $i=>$cid) {
            $wc = $wcrit[$i];
            foreach ($altIds as $aid) {
                $scores[$aid] += $wc * ($local[$cid][$aid] ?? 0.0);
            }
        }
        arsort($scores);

        return [
            'scores' => $scores,
            'criteria_ids' => $critIds,
            'criteria_weights' => array_combine($critIds, $wcrit),
            'cr_criteria' => $CR,
        ];
    }

    private function hasNonUnit($A) {
        $n = count($A);
        for ($i=0; $i<$n; $i++) {
            for ($j=0; $j<$n; $j++) {
                if ($i!==$j && abs($A[$i][$j]-1.0) > 1e-9) return true;
            }
        }
        return false;
    }

    private function fallbackLocalWeights($criterion_id, $altIds) {
        // Ambil nilai numerik alternatif pada kriteria ini
        $stmt = $this->pdo->prepare("SELECT alternative_id, value FROM alternative_values WHERE criterion_id=?");
        $stmt->execute([$criterion_id]);
        $rows = $stmt->fetchAll();
        $values = [];
        foreach ($altIds as $aid) $values[$aid] = null;
        foreach ($rows as $r) $values[(int)$r['alternative_id']] = floatval($r['value']);

        // Tipe kriteria
        $type = $this->pdo->prepare("SELECT type FROM criteria WHERE id=?");
        $type->execute([$criterion_id]);
        $t = $type->fetchColumn() ?: 'benefit';

        $valid = array_filter($values, fn($v)=>$v !== null);
        if (count($valid) === 0) {
            // rata
            $m = count($altIds); $res = [];
            foreach ($altIds as $aid) $res[$aid] = 1.0/$m;
            return $res;
        }
        $minv = min($valid); $maxv = max($valid);
        $norm = [];
        foreach ($altIds as $aid) {
            $v = $values[$aid];
            if ($v === null) { $norm[$aid] = 0.0; continue; }
            if ($t === 'benefit') {
                $den = ($maxv>0)?$maxv:1; $norm[$aid] = $v / $den;
            } else {
                $num = ($minv>0)?$minv:1; $norm[$aid] = $num / max($v, 1e-12);
            }
        }
        $sum = array_sum($norm); if ($sum<=0) $sum=1;
        foreach ($norm as $k=>$v) $norm[$k] = $v/$sum;
        return $norm;
    }
}
