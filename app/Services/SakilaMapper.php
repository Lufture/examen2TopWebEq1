<?php

namespace App\Services;

class SakilaMapper
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function mapRating(?string $rated): string {
        $valid = ['G','PG','PG-13','R','NC-17'];
        $r = strtoupper((string)$rated);
        // normalizaciones comunes
        $r = str_replace(['PG13','PG_13','PG- 13'], 'PG-13', $r);
        if (in_array($r, $valid, true)) return $r;
        return 'PG-13';
    }
}
