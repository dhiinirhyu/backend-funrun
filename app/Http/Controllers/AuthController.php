<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Login User
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only(
            'email',
            'password'
        );

        if (!$token = Auth::attempt($credentials)) {

            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        $user = Auth::user()->load('event');

        return response()->json([
            'message' => 'Login berhasil',

            'token' => $token,

            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'event_id' => $user->event_id,
            ],

            'role' => $user->role,

            'event_id' => $user->event_id,

            'event' => $user->event
                ? [
                    'id' => $user->event->id,
                    'nama_event' => $user->event->nama_event,
                    'lokasi' => $user->event->lokasi,
                    'tanggal_event' => $user->event->tanggal_event,
                ]
                : null
        ]);
    }

    /**
     * Current Login User
     */
    public function me()
    {
        $user = Auth::user()->load('event');

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'event_id' => $user->event_id,
            'event' => $user->event
        ]);
    }

    /**
     * Logout User
     */
    public function logout()
    {
        Auth::logout();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }
}