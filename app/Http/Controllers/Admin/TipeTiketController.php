<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TipeTiket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipeTiketController extends Controller
{
    // READ (daftar tipe + jumlah tiket + total stok)
    public function index()
    {
        $tipeTikets = TipeTiket::withCount('tikets')
            ->withSum('tikets', 'stok')
            ->orderBy('nama')
            ->get();

        return view('admin.tipe-tiket.index', compact('tipeTikets'));
    }

    // READ (detail: tiket-tiket yang memakai tipe ini, per event)
    public function show(string $id)
    {
        $tipeTiket = TipeTiket::with('tikets.event')->findOrFail($id);

        // hanya event yang BELUM punya tiket bertipe ini yang bisa dipilih saat tambah
        $events = Event::whereDoesntHave('tikets', function ($query) use ($tipeTiket) {
            $query->where('tipe_tiket_id', $tipeTiket->id);
        })->orderBy('judul')->get();

        return view('admin.tipe-tiket.show', compact('tipeTiket', 'events'));
    }

    // CREATE
    public function store(Request $request)
    {
        $payload = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tikets,nama',
        ], [
            'nama.required' => 'Nama tipe tiket wajib diisi.',
            'nama.unique' => 'Nama tipe tiket sudah ada.',
        ]);

        TipeTiket::create($payload);

        return redirect()->route('admin.tipe-tikets.index')
            ->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    // UPDATE
    public function update(Request $request, string $id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);

        $payload = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tipe_tikets', 'nama')->ignore($tipeTiket->id),
            ],
        ], [
            'nama.required' => 'Nama tipe tiket wajib diisi.',
            'nama.unique' => 'Nama tipe tiket sudah ada.',
        ]);

        $tipeTiket->update($payload);

        return redirect()->route('admin.tipe-tikets.index')
            ->with('success', 'Tipe tiket berhasil diperbarui.');
    }

    // DELETE
    public function destroy(string $id)
    {
        $tipeTiket = TipeTiket::withCount('tikets')->findOrFail($id);

        // tipe yang masih dipakai tiket tidak boleh dihapus
        if ($tipeTiket->tikets_count > 0) {
            return redirect()->route('admin.tipe-tikets.index')
                ->with('error', "Tipe tiket \"{$tipeTiket->nama}\" tidak bisa dihapus karena masih dipakai {$tipeTiket->tikets_count} tiket. Hapus tiketnya dulu lewat tombol Kelola Tiket.");
        }

        $tipeTiket->delete();

        return redirect()->route('admin.tipe-tikets.index')
            ->with('success', 'Tipe tiket berhasil dihapus.');
    }
}