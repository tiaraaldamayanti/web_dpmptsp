<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MekanismePengaduan;
use App\Models\SaranaPengaduan;
use App\Models\JangkaPengaduan;

class PengaduanController extends Controller
{
    // Dashboard admin
    public function index()
    {
        return view('admin.pengaduan.index');
    }

    // Halaman user: gabungkan Mekanisme & Sarana
    public function userIndex()
    {
        $mekanisme = MekanismePengaduan::latest()->get();
        $sarana    = SaranaPengaduan::latest()->get();
        $jangka    = JangkaPengaduan::latest()->get();

        return view('user.mekanisme.mekanisme', compact('mekanisme', 'sarana', 'jangka'));
    }
}
