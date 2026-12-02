<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $notifications = Notifikasi::with('aspirasi')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return view('notifikasi', [
            'notifications' => $notifications,
            'unreadCount' => Notifikasi::where('user_id', $request->user()->id)
                ->where('is_read', false)
                ->count(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function markAllRead(Request $request): RedirectResponse
    {
        Notifikasi::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi sudah ditandai dibaca.');
    }

    /**
     * Display the specified resource.
     */
    public function markAsRead(Request $request, Notifikasi $notifikasi): RedirectResponse
    {
        abort_unless($notifikasi->user_id === $request->user()->id, 404);
        $notifikasi->update(['is_read' => true]);

        return redirect()->route('aspirasi-saya')->with('success', 'Notifikasi sudah ditandai dibaca.');
    }
}
