<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TiketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'event_id' => 'required|exists:events,id',
            'tipe_tiket_id' => [
                'required',
                'exists:tipe_tikets,id',
                // satu event tidak boleh punya dua tiket bertipe sama
                Rule::unique('tikets', 'tipe_tiket_id')->where('event_id', $request->event_id),
            ],
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ], [
            'tipe_tiket_id.unique' => 'Event ini sudah memiliki tiket dengan tipe tersebut.',
        ]);

        $ticket = Tiket::create($validatedData);

        return $this->redirectSetelahSimpan($request, $ticket, 'Ticket berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ticket = Tiket::findOrFail($id);

        $validatedData = $request->validate([
            'tipe_tiket_id' => [
                'required',
                'exists:tipe_tikets,id',
                Rule::unique('tikets', 'tipe_tiket_id')
                    ->where('event_id', $ticket->event_id)
                    ->ignore($ticket->id),
            ],
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ], [
            'tipe_tiket_id.unique' => 'Event ini sudah memiliki tiket dengan tipe tersebut.',
        ]);

        $ticket->update($validatedData);

        return $this->redirectSetelahSimpan($request, $ticket, 'Ticket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $ticket = Tiket::findOrFail($id);
        $ticket->delete();

        return $this->redirectSetelahSimpan($request, $ticket, 'Ticket berhasil dihapus.');
    }

    /**
     * Kembali ke halaman asal: halaman Kelola Tiket (tipe tiket) atau Detail Event.
     */
    private function redirectSetelahSimpan(Request $request, Tiket $ticket, string $pesan)
    {
        if ($request->input('from') === 'tipe-tiket') {
            return redirect()->route('admin.tipe-tikets.show', $ticket->tipe_tiket_id)
                ->with('success', $pesan);
        }

        return redirect()->route('admin.events.show', $ticket->event_id)
            ->with('success', $pesan);
    }
}