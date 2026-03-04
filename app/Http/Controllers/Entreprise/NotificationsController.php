<?php

namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    // ── Page principale ───────────────────────────────────────
    public function index(Request $request)
    {
        $user = Auth::user();

        $notifications = $user->notifications()
            ->latest()
            ->get()
            ->map(function ($n) {
                return [
                    'id'             => $n->id,
                    'data'           => $n->data,
                    'read_at'        => $n->read_at,
                    'created_at'     => $n->created_at,
                    'created_at_diff'=> $n->created_at->diffForHumans(),
                    'type'           => class_basename($n->type),
                ];
            });

        // Format JSON pour la topbar dropdown
        if ($request->wantsJson() || $request->get('format') === 'json') {
            return response()->json([
                'notifications' => $notifications->take(10),
            ]);
        }

        // Format Blade pour la page
        $notifications = $user->notifications()->latest()->get();

        return view('entreprise.notifications', compact('notifications'));
    }

    // ── Marquer une notif comme lue ───────────────────────────
    public function markRead(Request $request)
    {
        $notification = Auth::user()
            ->notifications()
            ->findOrFail($request->id);

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    // ── Marquer une notif comme non lue ──────────────────────
    public function markUnread(Request $request)
    {
        $notification = Auth::user()
            ->notifications()
            ->findOrFail($request->id);

        $notification->update(['read_at' => null]);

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