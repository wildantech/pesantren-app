<?php

namespace App\Helpers;

class Terbilang {
    public static function rupiah($angka) {
        $formatter = new \NumberFormatter("id", \NumberFormatter::SPELLOUT);
        return $formatter->format($angka);
    }
}
