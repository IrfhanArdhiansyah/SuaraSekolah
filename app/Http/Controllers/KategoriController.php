<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * @var array<string, array{label: string, icon: string}>
     */
    private const FORM_OPTIONS = [
        'fasilitas' => ['label' => 'Fasilitas & Kelas', 'icon' => 'tools'],
        'teknologi' => ['label' => 'Teknologi & Wi-Fi', 'icon' => 'wifi'],
        'kebersihan' => ['label' => 'Kebersihan & Sanitasi', 'icon' => 'droplet'],
        'pembelajaran' => ['label' => 'Pembelajaran', 'icon' => 'book'],
        'kegiatan' => ['label' => 'Ekskul & OSIS', 'icon' => 'users'],
        'lainnya' => ['label' => 'Saran & Inovasi', 'icon' => 'bulb'],
    ];

    /**
     * @return array<int, array{value: string, label: string, icon: string}>
     */
    public static function formOptions(): array
    {
        $options = [];

        foreach (self::FORM_OPTIONS as $value => $option) {
            $options[] = [
                'value' => $value,
                'label' => $option['label'],
                'icon' => $option['icon'],
            ];
        }

        return $options;
    }

    /**
     * @return array<int, string>
     */
    public static function formValues(): array
    {
        return array_keys(self::FORM_OPTIONS);
    }

    public static function labelFor(string $value): ?string
    {
        return self::FORM_OPTIONS[$value]['label'] ?? null;
    }

    public static function iconForLabel(string $label): string
    {
        foreach (self::FORM_OPTIONS as $option) {
            if ($option['label'] === $label) {
                return $option['icon'];
            }
        }

        return 'message';
    }

    /**
     * @return array<string, string>
     */
    public static function iconsByLabel(): array
    {
        $icons = [];

        foreach (self::FORM_OPTIONS as $option) {
            $icons[$option['label']] = $option['icon'];
        }

        $icons['Lainnya'] = 'message';

        return $icons;
    }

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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        //
    }
}
