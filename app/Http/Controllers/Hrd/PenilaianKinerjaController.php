<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenilaianKinerjaController extends Controller
{
    public function index(): View
    {
        return view('hrd.transaksi.index', [
            'items' => PenilaianKinerja::with('karyawan.divisi')->latest('periode')->paginate(15),
            'type' => 'penilaian-kinerja',
        ]);
    }

    public function create(): View
    {
        return $this->form(new PenilaianKinerja);
    }

    public function store(Request $request): RedirectResponse
    {
        PenilaianKinerja::create($this->validated($request));

        return to_route('hrd.penilaian-kinerja.index')->with('success', 'Penilaian berhasil ditambahkan.');
    }

    public function edit(PenilaianKinerja $penilaian_kinerja): View
    {
        return $this->form($penilaian_kinerja);
    }

    public function update(Request $request, PenilaianKinerja $penilaian_kinerja): RedirectResponse
    {
        $penilaian_kinerja->update($this->validated($request, $penilaian_kinerja));

        return to_route('hrd.penilaian-kinerja.index')->with('success', 'Penilaian berhasil diperbarui.');
    }

    public function destroy(PenilaianKinerja $penilaian_kinerja): RedirectResponse
    {
        $penilaian_kinerja->delete();

        return back()->with('success', 'Penilaian berhasil dihapus.');
    }

    private function form(PenilaianKinerja $item): View
    {
        return view('hrd.transaksi.form', [
            'item' => $item,
            'type' => 'penilaian-kinerja',
            'karyawans' => Karyawan::with('divisi')->orderBy('kode')->get(),
        ]);
    }

    private function validated(Request $request, ?PenilaianKinerja $item = null): array
    {
        return $request->validate([
            'karyawan_id' => ['required', 'exists:karyawans,id'],
            'periode' => ['required', 'date', 'unique:penilaian_kinerjas,periode,'.$item?->id.',id,karyawan_id,'.$request->integer('karyawan_id')],
            'nilai_kinerja' => ['required', 'numeric', 'between:0,100'],
            'catatan' => ['nullable', 'max:1000'],
        ]);
    }
}
