<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Peserta;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'super_admin') {

            return response()->json([
                'total_event' => Event::count(),
                'total_peserta' => Peserta::count(),
                'sudah_checkin' => Peserta::where(
                    'status_checkin',
                    true
                )->count(),
                'belum_checkin' => Peserta::where(
                    'status_checkin',
                    false
                )->count()
            ]);
        }

        return response()->json([
            'total_event' => Event::where(
                'id',
                $user->event_id
            )->count(),

            'total_peserta' => Peserta::where(
                'event_id',
                $user->event_id
            )->count(),

            'sudah_checkin' => Peserta::where(
                'event_id',
                $user->event_id
            )
                ->where(
                    'status_checkin',
                    true
                )
                ->count(),

            'belum_checkin' => Peserta::where(
                'event_id',
                $user->event_id
            )
                ->where(
                    'status_checkin',
                    false
                )
                ->count()
        ]);
    }
}