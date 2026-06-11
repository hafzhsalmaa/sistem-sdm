<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\Turnover;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TurnoverController extends Controller
{
    public function index(Request $request): View
    {
        $items = Turnover::query()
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
            ->when($request->filled('status'), fn ($query) => $query->where('status_kerja', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('hrd.transaksi.index', [
            'items' => $items,
            'type' => 'turnover',
            'divisis' => Divisi::orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Turnover);
    }

    public function store(Request $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $data = $this->validated($request);
            $turnover = Turnover::query()->updateOrCreate(
                ['karyawan_id' => $data['karyawan_id']],
                $data
            );
            $turnover->karyawan()->update(['status' => $turnover->status_kerja]);
        });

        return to_route('hrd.turnover.index')->with('success', 'Turnover berhasil ditambahkan.');
    }

    public function edit(Turnover $turnover): View
    {
        return $this->form($turnover);
    }

    public function show(Turnover $turnover): View
    {
        return view('hrd.transaksi.show', ['item' => $turnover->load('karyawan.divisi'), 'type' => 'turnover']);
    }

    public function update(Request $request, Turnover $turnover): RedirectResponse
    {
        DB::transaction(function () use ($request, $turnover): void {
            $turnover->update($this->validated($request, $turnover));
            $turnover->karyawan()->update(['status' => $turnover->status_kerja]);
        });

        return to_route('hrd.turnover.index')->with('success', 'Turnover berhasil diperbarui.');
    }

    public function destroy(Turnover $turnover): RedirectResponse
    {
        DB::transaction(function () use ($turnover): void {
            $turnover->karyawan()->update(['status' => 'aktif']);
            $turnover->delete();
        });

        return back()->with('success', 'Turnover berhasil dihapus.');
    }

    private function form(Turnover $item): View
    {
        return view('hrd.transaksi.form', [
            'item' => $item,
            'type' => 'turnover',
            'karyawans' => Karyawan::with('divisi')->orderBy('kode')->get(),
        ]);
    }

    private function validated(Request $request, ?Turnover $item = null): array
    {
        $data = $request->validate([
            'karyawan_id' => ['required', 'exists:karyawans,id'],
            'status_kerja' => ['required', 'in:aktif,resign'],
            'tanggal_resign' => ['nullable', 'required_if:status_kerja,resign', 'date'],
            'keterangan' => ['nullable', 'max:255'],
        ]);

        if ($data['status_kerja'] === 'aktif') {
            $data['tanggal_resign'] = null;
            $data['keterangan'] = null;
        }

        return $data;
    }
}
