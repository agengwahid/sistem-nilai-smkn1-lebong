<?php

use App\Models\TahunAjar;

if (! function_exists('tahunAjarAktif')) {
    function tahunAjarAktif() {
        return TahunAjar::where('aktif', 1)->first();
    }
}

if (! function_exists('semesterAktif')) {
    function semesterAktif() {
        return optional(tahunAjarAktif())->semester_aktif;
    }
}
