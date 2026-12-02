<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $aspirasis = Aspirasi::with('kategori')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('dashboard', [
            'aspirasis' => $aspirasis,
            'counts' => $aspirasis->countBy('status'),
            'total' => $aspirasis->count(),
            'recent' => $aspirasis->take(4),
            'categoryIcons' => KategoriController::iconsByLabel(),
        ]);
    }
}
