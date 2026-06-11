<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(Request $request): View
    {
        $items = Absensi::query()
            ->with('karyawan.divisi')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim();
                $query->whereHas('karyawan', fn ($query) => $query
                    ->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%"));
            })
            ->when($request->filled('divisi'), fn ($query) => $query->whereHas(
                'karyawan',
                fn ($query) => $query->where('divisi_id', $request->integer('divisi'))
            ))
            ->when($request->filled('bulan'), fn ($query) => $query->whereMonth('periode', $request->integer('bulan')))
            ->when($request->filled('tahun'), fn ($query) => $query->whereYear('periode', $request->integer('tahun')))
            ->latest('periode')
            ->paginate(15)
            ->withQueryString();

        return view('hrd.transaksi.index', [
            'items' => $items,
            'type' => 'absensi',
            'divisis' => Divisi::orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Absensi);
    }

    public function store(Request $request): RedirectResponse
    {
        Absensi::create($this->validated($request));

        return to_route('hrd.absensi.index')->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function edit(Absensi $absensi): View
    {
        return $this->form($absensi);
    }

    public function show(Absensi $absensi): View
    {
        return view('hrd.transaksi.show', ['item' => $absensi->load('karyawan.divisi'), 'type' => 'absensi']);
    }

    public function update(Request $request, Absensi $absensi): RedirectResponse
    {
        $absensi->update($this->validated($request, $absensi));

        return to_route('hrd.absensi.index')->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(Absensi $absensi): RedirectResponse
    {
        $absensi->delete();

        return back()->with('success', 'Absensi berhasil dihapus.');
    }

    private function form(Absensi $item): View
    {
        return view('hrd.transaksi.form', [
            'item' => $item,
            'type' => 'absensi',
            'karyawans' => Karyawan::with('divisi')->orderBy('kode')->get(),
        ]);
    }

    private function validated(Request $request, ?Absensi $item = null): array
    {
        $validated = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawans,id'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
            'hari_kerja' => ['required', 'integer', 'between:1,31'],
            'hadir' => ['required', 'integer', 'min:0', 'lte:hari_kerja'],
            'terlambat' => ['required', 'integer', 'min:0', 'lte:hadir'],
        ]);

        $periode = Carbon::create($validated['tahun'], $validated['bulan'], 1)->format('Y-m-d');
        $duplicate = Absensi::query()
            ->where('karyawan_id', $validated['karyawan_id'])
            ->whereDate('periode', $periode)
            ->when($item, fn ($query) => $query->whereKeyNot($item->id))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'bulan' => 'Data absensi untuk karyawan dan periode tersebut sudah tersedia.',
            ]);
        }

        unset($validated['bulan'], $validated['tahun']);
        $validated['periode'] = $periode;

        return $validated;
    }
}
