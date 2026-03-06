<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    // ── Page + JSON pour topbar ───────────────────────────────
    public function index(Request $request)
    {
        $user = Auth::user();

        // Format JSON pour la topbar dropdown
        if ($request->wantsJson() || $request->get('format') === 'json') {
            $notifications = $user->notifications()
                ->latest()
                ->take(10)
                ->get()
                ->map(function ($n) {
                    return [
                        'id'              => $n->id,
                        'data'            => $n->data,
                        'read_at'         => $n->read_at,
                        'created_at'      => $n->created_at,
                        'created_at_diff' => $n->created_at->diffForHumans(),
                    ];
                });

            return response()->json(['notifications' => $notifications]);
        }

        // Format Blade pour la page complète
        $notifications = $user->notifications()->latest()->get();

        return view('candidat.notifications', compact('notifications'));
    }

    // ── Marquer une notif comme lue ───────────────────────────
    public function markRead(Request $request)
    {
        Auth::user()
            ->notifications()
            ->findOrFail($request->id)
            ->markAsRead();

        return response()->json(['success' => true]);
    }

    // ── Marquer une notif comme non lue ──────────────────────
    public function markUnread(Request $request)
    {
        Auth::user()
            ->notifications()
            ->findOrFail($request->id)
            ->update(['read_at' => null]);

        return response()->json(['success' => true]);
    }

    // ── Marquer toutes comme lues ─────────────────────────────
    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return response()->json(['success' => true]);
    }

    // ── Supprimer une notification ────────────────────────────
    public function destroy($id)
    {
        Auth::user()
            ->notifications()
            ->findOrFail($id)
            ->delete();

        return response()->json(['success' => true]);
    }
}