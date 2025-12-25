<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Mengajar;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = Auth::user()->guru;

        return view('guru.dashboard', [
            'totalMengajar' => Mengajar::where('guru_id', $guru->id)->count()
        ]);
    }
}
