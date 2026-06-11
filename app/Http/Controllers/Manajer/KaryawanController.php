<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    public function index(Request $request): View
    {
        $items = Karyawan::with(['jabatan', 'turnover'])
            ->where('divisi_id', $request->user()->divisi_id)
            ->orderBy('kode')
            ->paginate(15);

        return view('manajer.karyawan.index', compact('items'));
    }
}
