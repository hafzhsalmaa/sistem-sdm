<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DivisiController extends Controller
{
    public function index(Request $request): View
    {
        $items = Divisi::query()
            ->withCount('karyawans')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim();
                $query->where(fn ($query) => $query
                    ->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%"));
            })
            ->orderBy('kode')
            ->paginate(15)
            ->withQueryString();

        return view('hrd.master.index', compact('items') + ['type' => 'divisi']);
    }

    public function create(): View
    {
        return view('hrd.master.form', ['item' => new Divisi, 'type' => 'divisi']);
    }

    public function store(Request $request): RedirectResponse
    {
        Divisi::create($this->validated($request));

        return to_route('hrd.divisi.index')->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function edit(Divisi $divisi): View
    {
        return view('hrd.master.form', ['item' => $divisi, 'type' => 'divisi']);
    }

    public function show(Divisi $divisi): View
    {
        return view('hrd.master.show', ['item' => $divisi->loadCount('karyawans'), 'type' => 'divisi']);
    }

    public function update(Request $request, Divisi $divisi): RedirectResponse
    {
        $divisi->update($this->validated($request, $divisi));

        return to_route('hrd.divisi.index')->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Divisi $divisi): RedirectResponse
    {
        abort_if($divisi->karyawans()->exists() || $divisi->users()->exists(), 422, 'Divisi masih digunakan.');
        $divisi->delete();

        return to_route('hrd.divisi.index')->with('success', 'Divisi berhasil dihapus.');
    }

    private function validated(Request $request, ?Divisi $divisi = null): array
    {
        return $request->validate([
            'kode' => ['required', 'max:10', 'unique:divisis,kode,'.$divisi?->id],
            'nama' => ['required', 'max:255'],
            'deskripsi' => ['nullable', 'max:255'],
        ]);
    }
}
