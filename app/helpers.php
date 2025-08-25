<?php
// app/helpers.php

if (!function_exists('generateProductCode')) {
    function generateProductCode()
    {
        $year = date('Y');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        return "PRD-{$year}-{$random}";
    }
}