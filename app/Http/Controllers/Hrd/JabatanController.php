<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JabatanController extends Controller
{
    public function index(Request $request): View
    {
        $items = Jabatan::query()
            ->withCount('karyawans')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim();
                $query->where(fn ($query) => $query
                    ->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%"));
            })
            ->orderBy('level')
            ->paginate(15)
            ->withQueryString();

        return view('hrd.master.index', compact('items') + ['type' => 'jabatan']);
    }

    public function create(): View
    {
        return view('hrd.master.form', ['item' => new Jabatan, 'type' => 'jabatan']);
    }

    public function store(Request $request): RedirectResponse
    {
        Jabatan::create($this->validated($request));

        return to_route('hrd.jabatan.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan): View
    {
        return view('hrd.master.form', ['item' => $jabatan, 'type' => 'jabatan']);
    }

    public function show(Jabatan $jabatan): View
    {
        return view('hrd.master.show', ['item' => $jabatan->loadCount('karyawans'), 'type' => 'jabatan']);
    }

    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $jabatan->update($this->validated($request, $jabatan));

        return to_route('hrd.jabatan.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan): RedirectResponse
    {
        abort_if($jabatan->karyawans()->exists(), 422, 'Jabatan masih digunakan.');
        $jabatan->delete();

        return to_route('hrd.jabatan.index')->with('success', 'Jabatan berhasil dihapus.');
    }

    private function validated(Request $request, ?Jabatan $jabatan = null): array
    {
        return $request->validate([
            'kode' => ['required', 'max:10', 'unique:jabatans,kode,'.$jabatan?->id],
            'nama' => ['required', 'max:255'],
            'level' => ['required', 'integer', 'between:1,10'],
        ]);
    }
}
