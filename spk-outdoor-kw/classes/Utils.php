<?php
class Utils {
    public static function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

    public static function toFloat($s) {
        if ($s === null || $s === '') return null;
        $s = str_replace([','], ['.'], $s);
        return floatval($s);
    }

    public static function redirect($path) {
        header("Location: " . $path);
        exit;
    }

    public static function saatyScaleOptions() {
        // 1..9 dan kebalikannya
        $opt = [];
        $labels = [
            1 => '1 - Sama Penting',
            2 => '2 - Mendekati Sedikit Lebih Penting',
            3 => '3 - Sedikit Lebih Penting',
            4 => '4 - Mendekati Cukup Lebih Penting',
            5 => '5 - Cukup Lebih Penting',
            6 => '6 - Mendekati Sangat Lebih Penting',
            7 => '7 - Sangat Lebih Penting',
            8 => '8 - Mendekati Ekstrem Lebih Penting',
            9 => '9 - Ekstrem Lebih Penting',
        ];
        foreach ($labels as $k=>$v) {
            $opt[(string)$k] = $v;
        }
        // reciprocals
        for ($k=2; $k<=9; $k++) {
            $r = "1/$k";
            $opt[$r] = $r . " - " . $labels[$k];
        }
        return $opt;
    }

    public static function saatyToFloat($val) {
        if (strpos($val, '1/') === 0) {
            $d = floatval(substr($val, 2));
            return 1.0 / $d;
        }
        return floatval($val);
    }
}
