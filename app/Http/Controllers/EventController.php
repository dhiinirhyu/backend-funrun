<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * List Event
     */
    public function index()
    {
        $user = Auth::user();

        // Super Admin lihat semua event
        if ($user->role === 'super_admin') {

            return response()->json([
                'message' => 'Data event berhasil diambil',
                'data' => Event::latest()->get()
            ]);
        }

        // Admin & Admin View hanya event yang ditugaskan
        return response()->json([
            'message' => 'Data event berhasil diambil',
            'data' => Event::where(
                'id',
                $user->event_id
            )->get()
        ]);
    }

    /**
     * Tambah Event
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tanggal_event' => 'required|date',
            'nomor_awal' => 'required|integer',
            'nomor_akhir' => 'required|integer',
            'deskripsi' => 'nullable|string'
        ]);

        $event = Event::create([
            'nama_event' => $request->nama_event,
            'lokasi' => $request->lokasi,
            'tanggal_event' => $request->tanggal_event,
            'nomor_awal' => $request->nomor_awal,
            'nomor_akhir' => $request->nomor_akhir,
            'deskripsi' => $request->deskripsi
        ]);

        return response()->json([
            'message' => 'Event berhasil ditambahkan',
            'data' => $event
        ], 201);
    }

    /**
     * Detail Event
     */
    public function show($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'message' => 'Event tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'data' => $event
        ]);
    }

    /**
     * Update Event
     */
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'message' => 'Event tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_event' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tanggal_event' => 'required|date',
            'nomor_awal' => 'required|integer',
            'nomor_akhir' => 'required|integer',
            'deskripsi' => 'nullable|string'
        ]);

        $event->update([
            'nama_event' => $request->nama_event,
            'lokasi' => $request->lokasi,
            'tanggal_event' => $request->tanggal_event,
            'nomor_awal' => $request->nomor_awal,
            'nomor_akhir' => $request->nomor_akhir,
            'deskripsi' => $request->deskripsi
        ]);

        return response()->json([
            'message' => 'Event berhasil diupdate',
            'data' => $event
        ]);
    }

    /**
     * Hapus Event
     */
    public function destroy($id)
    {
        $event = Event::with('users')->find($id);

        if (!$event) {
            return response()->json([
                'message' => 'Event tidak ditemukan'
            ], 404);
        }

        // Cegah hapus event yang masih dipakai user
        if ($event->users()->count() > 0) {

            return response()->json([
                'message' => 'Event masih digunakan oleh user'
            ], 422);
        }

        $event->delete();

        return response()->json([
            'message' => 'Event berhasil dihapus'
        ]);
    }
}