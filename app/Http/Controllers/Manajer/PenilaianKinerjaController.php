<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenilaianKinerjaController extends Controller
{
    public function index(Request $request): View
    {
        $items = PenilaianKinerja::with('karyawan')
            ->whereHas('karyawan', fn ($query) => $query->where('divisi_id', $request->user()->divisi_id))
            ->latest('periode')
            ->paginate(15);

        return view('manajer.penilaian.index', compact('items'));
    }

    public function create(Request $request): View
    {
        return $this->form($request, new PenilaianKinerja);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->assertEmployeeInManagerDivision($request, (int) $data['karyawan_id']);
        PenilaianKinerja::create($data);

        return to_route('manajer.penilaian-kinerja.index')->with('success', 'Nilai kinerja berhasil ditambahkan.');
    }

    public function edit(Request $request, PenilaianKinerja $penilaian_kinerja): View
    {
        $this->assertRecordInManagerDivision($request, $penilaian_kinerja);

        return $this->form($request, $penilaian_kinerja);
    }

    public function update(Request $request, PenilaianKinerja $penilaian_kinerja): RedirectResponse
    {
        $this->assertRecordInManagerDivision($request, $penilaian_kinerja);
        $data = $this->validated($request, $penilaian_kinerja);
        $this->assertEmployeeInManagerDivision($request, (int) $data['karyawan_id']);
        $penilaian_kinerja->update($data);

        return to_route('manajer.penilaian-kinerja.index')->with('success', 'Nilai kinerja berhasil diperbarui.');
    }

    private function form(Request $request, PenilaianKinerja $item): View
    {
        return view('manajer.penilaian.form', [
            'item' => $item,
            'karyawans' => Karyawan::where('divisi_id', $request->user()->divisi_id)->orderBy('kode')->get(),
        ]);
    }

    private function assertRecordInManagerDivision(Request $request, PenilaianKinerja $item): void
    {
        abort_unless($item->karyawan()->where('divisi_id', $request->user()->divisi_id)->exists(), 403);
    }

    private function assertEmployeeInManagerDivision(Request $request, int $employeeId): void
    {
        abort_unless(Karyawan::whereKey($employeeId)->where('divisi_id', $request->user()->divisi_id)->exists(), 403);
    }

    private function validated(Request $request, ?PenilaianKinerja $item = null): array
    {
        $validated = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawans,id'],
            'periode_bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
            'nilai_kinerja' => ['required', 'numeric', 'between:0,100'],
            'catatan' => ['nullable', 'max:1000'],
        ]);

        $periode = Carbon::create($validated['tahun'], $validated['periode_bulan'], 1)->format('Y-m-d');
        $duplicate = PenilaianKinerja::query()
            ->where('karyawan_id', $validated['karyawan_id'])
            ->whereDate('periode', $periode)
            ->when($item, fn ($query) => $query->whereKeyNot($item->id))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'periode_bulan' => 'Penilaian karyawan untuk periode tersebut sudah tersedia.',
            ]);
        }

        unset($validated['periode_bulan'], $validated['tahun']);
        $validated['periode'] = $periode;

        return $validated;
    }
}
