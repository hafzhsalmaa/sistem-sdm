<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    public function index(Request $request): View
    {
        $items = Karyawan::query()
            ->with(['divisi', 'jabatan', 'turnover'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim();
                $query->where(fn ($query) => $query
                    ->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%"));
            })
            ->when($request->filled('divisi'), fn ($query) => $query->where('divisi_id', $request->integer('divisi')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->orderBy('kode')
            ->paginate(15)
            ->withQueryString();

        return view('hrd.karyawan.index', [
            'items' => $items,
            'divisis' => Divisi::orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Karyawan);
    }

    public function store(Request $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $karyawan = Karyawan::create($this->validated($request));
            $karyawan->turnover()->create(['status_kerja' => $karyawan->status]);
        });

        return to_route('hrd.karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function show(Karyawan $karyawan): View
    {
        return view('hrd.karyawan.show', [
            'item' => $karyawan->load(['divisi', 'jabatan', 'turnover', 'absensis', 'penilaianKinerjas']),
        ]);
    }

    public function edit(Karyawan $karyawan): View
    {
        return $this->form($karyawan);
    }

    public function update(Request $request, Karyawan $karyawan): RedirectResponse
    {
        DB::transaction(function () use ($request, $karyawan): void {
            $karyawan->update($this->validated($request, $karyawan));
            $karyawan->turnover()->updateOrCreate(
                ['karyawan_id' => $karyawan->id],
                ['status_kerja' => $karyawan->status]
            );
        });

        return to_route('hrd.karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan): RedirectResponse
    {
        $karyawan->delete();

        return to_route('hrd.karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }

    private function form(Karyawan $karyawan): View
    {
        return view('hrd.karyawan.form', [
            'item' => $karyawan,
            'divisis' => Divisi::orderBy('nama')->get(),
            'jabatans' => Jabatan::orderBy('level')->get(),
        ]);
    }

    private function validated(Request $request, ?Karyawan $karyawan = null): array
    {
        return $request->validate([
            'kode' => ['required', 'max:10', 'unique:karyawans,kode,'.$karyawan?->id],
            'nama' => ['required', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'umur' => ['required', 'integer', 'between:17,70'],
            'tanggal_masuk' => ['required', 'date'],
            'status' => ['required', 'in:aktif,resign'],
            'status_kerja' => ['required', 'in:tetap,kontrak,percobaan'],
            'divisi_id' => ['required', 'exists:divisis,id'],
            'jabatan_id' => ['required', 'exists:jabatans,id'],
        ]);
    }
}
