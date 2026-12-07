<?php

if (! function_exists('score_format')) {
    /** Nilai bulat tampil tanpa desimal (85), selain itu satu desimal (77.5). */
    function score_format(int|float|null $value): string
    {
        if ($value === null) {
            return '-';
        }

        return rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.');
    }
}
