<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    /**
     * Registry kategori formulir kirim aspirasi.
     *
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

    protected $fillable = [
        'nama_kategori',
    ];

    public function aspirasis(): HasMany
    {
        return $this->hasMany(Aspirasi::class);
    }

    /**
     * Opsi chip kategori untuk formulir.
     *
     * @return array<int, array{value: string, label: string, icon: string}>
     */
    public static function formOptions(): array
    {
        return collect(self::FORM_OPTIONS)
            ->map(fn (array $option, string $value) => [
                'value' => $value,
                'label' => $option['label'],
                'icon' => $option['icon'],
            ])
            ->values()
            ->all();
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
}
