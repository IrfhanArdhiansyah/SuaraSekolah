<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $statusCounts = Aspirasi::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalAspirasi = (int) $statusCounts->sum();
        $completedAspirasi = (int) $statusCounts->get('Selesai', 0);

        return view('home', [
            'publicAspirasis' => Aspirasi::with('kategori')->latest()->take(4)->get(),
            'categoryIcons' => KategoriController::iconsByLabel(),
            'homeStats' => [
                'total' => $totalAspirasi,
                'completed' => $completedAspirasi,
                'inProgress' => (int) $statusCounts->get('Diproses', 0),
                'completionRate' => $totalAspirasi === 0 ? 0 : (int) round(($completedAspirasi / $totalAspirasi) * 100),
                'students' => User::where('role', 'user')->count(),
            ],
        ]);
    }
}
