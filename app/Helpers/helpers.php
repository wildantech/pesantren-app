<?php

if (!function_exists('convertToArabicNumerals')) {
    function convertToArabicNumerals($number) {
        $arabicNumerals = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        return str_replace(range(0, 9), $arabicNumerals, (string)$number);
    }
}

// Tambahkan fungsi ini di app/Helpers/helpers.php (atau UstadzController.php di luar kelas)
if (!function_exists('numberToArabicWords')) {
    function numberToArabicWords($num) {
        // Pastikan input adalah angka
        if (!is_numeric($num)) {
            return '-'; // Atau penanganan error lain
        }
        $num = (int)$num; // Pastikan integer

        $units = [
            0 => 'صفر', 1 => 'واحد', 2 => 'اثنين', 3 => 'ثلاثة', 4 => 'أربعة',
            5 => 'خمسة', 6 => 'ستة', 7 => 'سبعة', 8 => 'ثمانية', 9 => 'تسعة'
        ];
        $tens = [
            10 => 'عشرة', 20 => 'عشرون', 30 => 'ثلاثون', 40 => 'أربعون',
            50 => 'خمسون', 60 => 'ستون', 70 => 'سبعون', 80 => 'ثمانون', 90 => 'تسعون'
        ];
        $teens = [
            11 => 'أحد عشر', 12 => 'اثنا عشر', 13 => 'ثلاثة عشر', 14 => 'أربعة عشر',
            15 => 'خمسة عشر', 16 => 'ستة عشر', 17 => 'سبعة عشر', 18 => 'ثمانية عشر',
            19 => 'تسعة عشر'
        ];

        if ($num < 10) {
            return $units[$num];
        } elseif ($num >= 11 && $num <= 19) {
            return $teens[$num];
        } elseif ($num % 10 === 0 && $num < 100) {
            return $tens[$num];
        } elseif ($num < 100) {
            $unit = $num % 10;
            $ten = $num - $unit;
            return $units[$unit] . ' و' . $tens[$ten];
        } elseif ($num === 100) {
            return 'مائة';
        }
        return (string)$num; // Fallback for numbers outside 0-100 or complex cases
    }
}