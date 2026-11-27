<?php

if (!function_exists('monthToNumber')) {
    function monthToNumber($month)
    {
        $month = strtolower($month);
        $map = [
            'januari' => 1,
            'februari' => 2,
            'maret' => 3,
            'april' => 4,
            'mei' => 5,
            'juni' => 6,
            'juli' => 7,
            'agustus' => 8,
            'september' => 9,
            'oktober' => 10,
            'november' => 11,
            'desember' => 12
        ];
        return $map[$month] ?? null;
    }
}
