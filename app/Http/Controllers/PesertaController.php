<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Event;
use Illuminate\Http\Request;

class PesertaController extends Controller
{

    public function publicEvents()
    {
        return response()->json([
            'message' => 'Data event berhasil diambil',
            'data' => Event::select(
                'id',
                'nama_event',
                'tanggal_event',
                'nomor_awal',
                'nomor_akhir'
            )->get()
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_peserta' => 'required|string|max:255',
            'no_hp' => [
                'required',
                'regex:/^[0-9]+$/',
                'min:10',
                'max:15'
            ],
            'event_id' => 'required|exists:events,id'
        ]);
        $event = Event::find($request->event_id);

        if (!$event) {
            return response()->json([
                'message' => 'Event tidak ditemukan'
            ], 404);
        }

        $usedNumbers = Peserta::where(
            'event_id',
            $event->id
        )
            ->pluck('nomor_peserta')
            ->toArray();

        $availableNumbers = [];

        for (
            $i = $event->nomor_awal;
            $i <= $event->nomor_akhir;
            $i++
        ) {
            if (!in_array($i, $usedNumbers)) {
                $availableNumbers[] = $i;
            }
        }

        if (count($availableNumbers) === 0) {
            return response()->json([
                'message' => 'Nomor peserta sudah habis'
            ], 400);
        }

        $randomNumber =
            $availableNumbers[
                array_rand($availableNumbers)
            ];

        $peserta = Peserta::create([
            'nama_peserta' => $request->nama_peserta,
            'no_hp' => $request->no_hp,
            'event_id' => $request->event_id,
            'nomor_peserta' => $randomNumber
        ]);

        return response()->json([
            'message' => 'Pendaftaran berhasil',
            'data' => [
                'id' => $peserta->id,
                'nama_peserta' => $peserta->nama_peserta,
                'no_hp' => $peserta->no_hp,
                'nomor_peserta' => $randomNumber,
                'event' => $event->nama_event
            ]
        ], 201);
    }

    /**
     * Ambil semua peserta
     */
    public function index()
    {
        $peserta = Peserta::with('event')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Data peserta berhasil diambil',
            'data' => $peserta
        ]);
    }

    /**
     * Tambah peserta
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_peserta' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'event_id' => 'required|exists:events,id',
            'nomor_peserta' => 'required|integer'
        ]);

        $event = Event::find($request->event_id);

        if (!$event) {
            return response()->json([
                'message' => 'Event tidak ditemukan'
            ], 404);
        }

        if (
            $request->nomor_peserta < $event->nomor_awal ||
            $request->nomor_peserta > $event->nomor_akhir
        ) {
            return response()->json([
                'message' => 'Nomor peserta di luar range event'
            ], 400);
        }

        $cekNomor = Peserta::where('event_id', $request->event_id)
            ->where('nomor_peserta', $request->nomor_peserta)
            ->exists();

        if ($cekNomor) {
            return response()->json([
                'message' => 'Nomor peserta sudah digunakan'
            ], 400);
        }

        $peserta = Peserta::create([
            'nama_peserta' => $request->nama_peserta,
            'no_hp' => $request->no_hp,
            'event_id' => $request->event_id,
            'nomor_peserta' => $request->nomor_peserta
        ]);

        return response()->json([
            'message' => 'Peserta berhasil ditambahkan',
            'data' => $peserta
        ], 201);
    }

    /**
     * Update peserta
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_peserta' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'event_id' => 'required|exists:events,id',
            'nomor_peserta' => 'required|integer'
        ]);

        $peserta = Peserta::find($id);

        if (!$peserta) {
            return response()->json([
                'message' => 'Peserta tidak ditemukan'
            ], 404);
        }

        $event = Event::find($request->event_id);

        if (!$event) {
            return response()->json([
                'message' => 'Event tidak ditemukan'
            ], 404);
        }

        if (
            $request->nomor_peserta < $event->nomor_awal ||
            $request->nomor_peserta > $event->nomor_akhir
        ) {
            return response()->json([
                'message' => 'Nomor peserta di luar range event'
            ], 400);
        }

        $cekNomor = Peserta::where('event_id', $request->event_id)
            ->where('nomor_peserta', $request->nomor_peserta)
            ->where('id', '!=', $id)
            ->exists();

        if ($cekNomor) {
            return response()->json([
                'message' => 'Nomor peserta sudah digunakan'
            ], 400);
        }

        $peserta->update([
            'nama_peserta' => $request->nama_peserta,
            'no_hp' => $request->no_hp,
            'event_id' => $request->event_id,
            'nomor_peserta' => $request->nomor_peserta
        ]);

        return response()->json([
            'message' => 'Peserta berhasil diupdate',
            'data' => $peserta
        ]);
    }

    /**
     * Hapus peserta
     */
    public function destroy($id)
    {
        $peserta = Peserta::find($id);

        if (!$peserta) {
            return response()->json([
                'message' => 'Peserta tidak ditemukan'
            ], 404);
        }

        $peserta->delete();

        return response()->json([
            'message' => 'Peserta berhasil dihapus'
        ]);
    }

    /**
     * Cari berdasarkan nomor peserta
     */
    public function findNumber($nomor)
    {
        $peserta = Peserta::with('event')
            ->where('nomor_peserta', $nomor)
            ->first();

        if (!$peserta) {
            return response()->json([
                'message' => 'Nomor peserta tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'id' => $peserta->id,
            'nama_peserta' => $peserta->nama_peserta,
            'nomor_peserta' => $peserta->nomor_peserta,
            'event_id' => $peserta->event_id,
            'event' => [
                'id' => $peserta->event->id,
                'nama_event' => $peserta->event->nama_event,
            ]
        ]);
    }
}