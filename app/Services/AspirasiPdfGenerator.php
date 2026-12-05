<?php

namespace App\Services;

use App\Models\Aspirasi;
use Illuminate\Support\Collection;

class AspirasiPdfGenerator
{
    private const PAGE_WIDTH = 595.28;
    private const PAGE_HEIGHT = 841.89;
    private const MARGIN_X = 42.0;
    private const CONTENT_WIDTH = 511.28;
    private const BOTTOM_LIMIT = 64.0;

    /** @var array<int, string> */
    private array $pages = [];
    private string $currentStream = '';
    private float $y = 790.0;

    /**
     * Generate PDF for a single completed aspiration (Point 2).
     */
    public function generateSingle(Aspirasi $aspirasi): string
    {
        $this->reset();
        $this->drawHeader(
            'Bukti Penanganan Aspirasi Siswa',
            'Dokumen resmi tindak lanjut aspirasi — Status: Selesai'
        );

        $this->drawSingleCard($aspirasi);

        return $this->compile();
    }

    /**
     * Generate PDF for Admin recapitulation of completed aspirations (Point 1).
     *
     * @param  Collection<int, Aspirasi>  $aspirasis
     */
    public function generateAdminRecap(Collection $aspirasis, string $filterSummary = 'Semua Kategori'): string
    {
        $this->reset();
        $this->drawHeader(
            'Rekapitulasi Aspirasi Selesai',
            'Panel Pengelola SuaraSekolah • Filter: ' . $filterSummary
        );

        $rated = $aspirasis->filter(fn (Aspirasi $item): bool => $item->penilaian !== null);
        $avgRating = $rated->isEmpty()
            ? '-'
            : number_format((float) $rated->avg(fn (Aspirasi $item): int => $item->penilaian->rating), 1) . ' / 5';

        $this->drawStatsBar([
            ['label' => 'Total Selesai', 'value' => (string) $aspirasis->count() . ' Laporan'],
            ['label' => 'Sudah Diulas', 'value' => (string) $rated->count() . ' Siswa'],
            ['label' => 'Rata-rata Rating', 'value' => $avgRating],
        ]);

        if ($aspirasis->isEmpty()) {
            $this->drawText('Belum ada aspirasi berstatus Selesai yang sesuai dengan filter.', self::MARGIN_X, 10.5, false, [0.39, 0.45, 0.55]);
        } else {
            foreach ($aspirasis as $index => $aspirasi) {
                $this->drawRecapItem($aspirasi, $index + 1, true);
            }
        }

        return $this->compile();
    }

    /**
     * Generate PDF for Student personal history of completed aspirations (Point 3).
     *
     * @param  Collection<int, Aspirasi>  $aspirasis
     */
    public function generateStudentHistory(Collection $aspirasis, string $studentName, string $studentEmail): string
    {
        $this->reset();
        $this->drawHeader(
            'Riwayat Aspirasi Selesai',
            'Siswa: ' . $studentName . ' (' . $studentEmail . ')'
        );

        $this->drawStatsBar([
            ['label' => 'Aspirasi Selesai', 'value' => (string) $aspirasis->count() . ' Laporan'],
            ['label' => 'Tanggal Cetak', 'value' => now()->format('d M Y')],
        ]);

        if ($aspirasis->isEmpty()) {
            $this->drawText('Belum ada aspirasi berstatus Selesai pada akun ini.', self::MARGIN_X, 10.5, false, [0.39, 0.45, 0.55]);
        } else {
            foreach ($aspirasis as $index => $aspirasi) {
                $this->drawRecapItem($aspirasi, $index + 1, false);
            }
        }

        return $this->compile();
    }

    private function reset(): void
    {
        $this->pages = [];
        $this->currentStream = '';
        $this->y = self::PAGE_HEIGHT - 48.0;
    }

    private function newPage(): void
    {
        if ($this->currentStream !== '') {
            $this->pages[] = $this->currentStream;
        }
        $this->currentStream = '';
        $this->y = self::PAGE_HEIGHT - 48.0;
    }

    private function ensureSpace(float $neededHeight): void
    {
        if ($this->y - $neededHeight < self::BOTTOM_LIMIT) {
            $this->newPage();
        }
    }

    private function drawHeader(string $title, string $subtitle): void
    {
        $this->drawText('SUARASEKOLAH • PORTAL ASPIRASI DIGITAL', self::MARGIN_X, 8.5, true, [0.15, 0.39, 0.92]);
        $this->y -= 18.0;
        $this->drawText($title, self::MARGIN_X, 17.0, true, [0.06, 0.09, 0.16]);
        $this->y -= 16.0;
        $this->drawText($subtitle, self::MARGIN_X, 9.5, false, [0.39, 0.45, 0.55]);
        $this->y -= 10.0;

        // Divider line
        $this->currentStream .= sprintf(
            "0.15 0.39 0.92 RG 1.5 w %.2F %.2F m %.2F %.2F l S\n",
            self::MARGIN_X,
            $this->y,
            self::PAGE_WIDTH - self::MARGIN_X,
            $this->y
        );
        $this->y -= 18.0;
    }

    /**
     * @param  array<int, array{label: string, value: string}>  $items
     */
    private function drawStatsBar(array $items): void
    {
        $count = count($items);
        if ($count === 0) {
            return;
        }

        $gap = 10.0;
        $boxWidth = (self::CONTENT_WIDTH - ($gap * ($count - 1))) / $count;
        $boxHeight = 44.0;
        $this->ensureSpace($boxHeight + 14.0);
        $topY = $this->y;

        foreach ($items as $i => $item) {
            $x = self::MARGIN_X + ($i * ($boxWidth + $gap));
            $bottomY = $topY - $boxHeight;

            $this->currentStream .= sprintf(
                "0.96 0.97 0.99 rg 0.85 0.89 0.94 RG 0.8 w %.2F %.2F %.2F %.2F re B\n",
                $x,
                $bottomY,
                $boxWidth,
                $boxHeight
            );

            $this->drawTextAt($item['label'], $x + 10.0, $topY - 15.0, 8.0, false, [0.39, 0.45, 0.55]);
            $this->drawTextAt($item['value'], $x + 10.0, $topY - 32.0, 11.5, true, [0.06, 0.09, 0.16]);
        }

        $this->y = $topY - $boxHeight - 16.0;
    }

    private function drawSingleCard(Aspirasi $aspirasi): void
    {
        $rows = [
            ['Judul Aspirasi', $aspirasi->judul],
            ['Kategori', $aspirasi->kategori?->nama_kategori ?? 'Lainnya'],
            ['Unit Penanganan', $aspirasi->penugasan?->unit?->nama_unit ?? '-'],
            ['Status', $aspirasi->status],
            ['Pengirim', ($aspirasi->user?->name ?? 'Siswa') . ($aspirasi->user?->email ? ' (' . $aspirasi->user->email . ')' : '')],
            ['Tanggal Kejadian', $aspirasi->tanggal?->format('d M Y') ?? '-'],
            ['Lokasi', $aspirasi->lokasi ?: '-'],
        ];

        foreach ($rows as [$label, $val]) {
            $lines = $this->wrapText($val, 68);
            $this->ensureSpace(max(1, count($lines)) * 14.0 + 10.0);
            $this->drawTextAt($label . ':', self::MARGIN_X, $this->y, 9.5, true, [0.28, 0.33, 0.41]);
            foreach ($lines as $idx => $line) {
                $this->drawTextAt($line, self::MARGIN_X + 120.0, $this->y - ($idx * 13.5), 9.5, false, [0.06, 0.09, 0.16]);
            }
            $this->y -= (max(1, count($lines)) * 13.5) + 6.0;
        }

        $this->y -= 6.0;
        $this->drawSectionBlock('Deskripsi & Usulan Siswa', $aspirasi->isi_aspirasi, [0.97, 0.98, 0.99], [0.85, 0.89, 0.94]);

        $responseText = $aspirasi->tanggapan ?: 'Laporan telah ditindaklanjuti dan diselesaikan.';
        $this->drawSectionBlock('Tanggapan Resmi Sekolah', $responseText, [0.94, 0.99, 0.96], [0.73, 0.97, 0.82]);

        if ($aspirasi->penilaian) {
            $ratingText = 'Rating: ' . $aspirasi->penilaian->rating . ' / 5 Bintang';
            if ($aspirasi->penilaian->komentar) {
                $ratingText .= "\nUlasan: \"" . $aspirasi->penilaian->komentar . '"';
            }
            $this->drawSectionBlock('Penilaian & Ulasan Siswa', $ratingText, [1.0, 0.98, 0.92], [0.99, 0.89, 0.54]);
        }
    }

    private function drawRecapItem(Aspirasi $aspirasi, int $number, bool $includeStudent): void
    {
        $descLines = $this->wrapText($aspirasi->isi_aspirasi, 86);
        $respText = $aspirasi->tanggapan ? ('Tanggapan: ' . $aspirasi->tanggapan) : 'Tanggapan: -';
        $respLines = $this->wrapText($respText, 86);

        $ratingLines = [];
        if ($aspirasi->penilaian) {
            $rLine = 'Rating: ' . $aspirasi->penilaian->rating . '/5';
            if ($aspirasi->penilaian->komentar) {
                $rLine .= ' - "' . $aspirasi->penilaian->komentar . '"';
            }
            $ratingLines = $this->wrapText($rLine, 86);
        }

        $needed = 48.0 + (count($descLines) * 12.0) + (count($respLines) * 12.0) + (count($ratingLines) * 12.0);
        $this->ensureSpace(min($needed, 220.0));

        $metaParts = [
            $aspirasi->kategori?->nama_kategori ?? 'Lainnya',
            $aspirasi->tanggal?->format('d M Y') ?? '-',
            $aspirasi->lokasi ?: '-',
        ];
        if ($includeStudent && $aspirasi->user) {
            $metaParts[] = $aspirasi->user->name;
        }

        $this->drawText($number . '. ' . $aspirasi->judul . '  [Selesai]', self::MARGIN_X, 11.0, true, [0.06, 0.09, 0.16]);
        $this->y -= 13.5;
        $this->drawText(implode('  |  ', $metaParts), self::MARGIN_X + 12.0, 8.5, false, [0.39, 0.45, 0.55]);
        $this->y -= 13.0;

        foreach ($descLines as $line) {
            $this->ensureSpace(14.0);
            $this->drawText($line, self::MARGIN_X + 12.0, 9.0, false, [0.20, 0.25, 0.33]);
            $this->y -= 12.0;
        }

        foreach ($respLines as $line) {
            $this->ensureSpace(14.0);
            $this->drawText($line, self::MARGIN_X + 12.0, 9.0, true, [0.02, 0.47, 0.34]);
            $this->y -= 12.0;
        }

        foreach ($ratingLines as $line) {
            $this->ensureSpace(14.0);
            $this->drawText($line, self::MARGIN_X + 12.0, 8.8, false, [0.71, 0.33, 0.04]);
            $this->y -= 12.0;
        }

        // Subtle separator
        $this->y -= 4.0;
        $this->currentStream .= sprintf(
            "0.89 0.91 0.94 RG 0.6 w %.2F %.2F m %.2F %.2F l S\n",
            self::MARGIN_X,
            $this->y,
            self::PAGE_WIDTH - self::MARGIN_X,
            $this->y
        );
        $this->y -= 12.0;
    }

    /**
     * @param  array{float, float, float}  $fillRgb
     * @param  array{float, float, float}  $borderRgb
     */
    private function drawSectionBlock(string $heading, string $body, array $fillRgb, array $borderRgb): void
    {
        $paragraphs = preg_split('/\r\n|\r|\n/', $body) ?: [$body];
        $lines = [];
        foreach ($paragraphs as $para) {
            foreach ($this->wrapText($para, 84) as $wrapped) {
                $lines[] = $wrapped;
            }
        }
        if ($lines === []) {
            $lines = ['-'];
        }

        $boxHeight = 28.0 + (count($lines) * 13.5);
        $this->ensureSpace($boxHeight + 12.0);
        $topY = $this->y;
        $bottomY = $topY - $boxHeight;

        $this->currentStream .= sprintf(
            "%.2F %.2F %.2F rg %.2F %.2F %.2F RG 0.8 w %.2F %.2F %.2F %.2F re B\n",
            $fillRgb[0],
            $fillRgb[1],
            $fillRgb[2],
            $borderRgb[0],
            $borderRgb[1],
            $borderRgb[2],
            self::MARGIN_X,
            $bottomY,
            self::CONTENT_WIDTH,
            $boxHeight
        );

        $this->drawTextAt($heading, self::MARGIN_X + 12.0, $topY - 16.0, 9.5, true, [0.06, 0.09, 0.16]);
        foreach ($lines as $i => $line) {
            $this->drawTextAt($line, self::MARGIN_X + 12.0, $topY - 32.0 - ($i * 13.5), 9.2, false, [0.20, 0.25, 0.33]);
        }

        $this->y = $bottomY - 12.0;
    }

    /**
     * @param  array{float, float, float}  $rgb
     */
    private function drawText(string $text, float $x, float $size, bool $bold, array $rgb): void
    {
        $this->drawTextAt($text, $x, $this->y, $size, $bold, $rgb);
    }

    /**
     * @param  array{float, float, float}  $rgb
     */
    private function drawTextAt(string $text, float $x, float $y, float $size, bool $bold, array $rgb): void
    {
        $font = $bold ? 'F2' : 'F1';
        $escaped = $this->escapePdfText($text);
        $this->currentStream .= sprintf(
            "BT /%s %.2F Tf %.2F %.2F %.2F rg 1 0 0 1 %.2F %.2F Tm (%s) Tj ET\n",
            $font,
            $size,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $y,
            $escaped
        );
    }

    /**
     * @return array<int, string>
     */
    private function wrapText(string $text, int $maxChars): array
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? '');
        if ($clean === '') {
            return [''];
        }

        return explode("\n", wordwrap($clean, $maxChars, "\n", true));
    }

    private function escapePdfText(string $text): string
    {
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        $safe = $converted !== false ? $converted : $text;

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $safe);
    }

    private function compile(): string
    {
        if ($this->currentStream !== '' || $this->pages === []) {
            $this->pages[] = $this->currentStream;
        }

        $totalPages = count($this->pages);
        $objects = [];

        // 1: Catalog, 2: Pages, 3: F1 Helvetica, 4: F2 Helvetica-Bold
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $pageObjectIds = [];

        $nextId = 5;
        foreach ($this->pages as $idx => $stream) {
            $footerText = sprintf(
                "Dicetak dari SuaraSekolah pada %s  |  Halaman %d dari %d",
                now()->format('d/m/Y H:i'),
                $idx + 1,
                $totalPages
            );
            $stream .= sprintf(
                "BT /F1 8.00 Tf 0.55 0.60 0.68 rg 1 0 0 1 %.2F 32.00 Tm (%s) Tj ET\n",
                self::MARGIN_X,
                $this->escapePdfText($footerText)
            );

            $contentId = $nextId++;
            $pageId = $nextId++;
            $pageObjectIds[] = $pageId;

            $objects[$contentId] = "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream";
            $objects[$pageId] = sprintf(
                "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>",
                self::PAGE_WIDTH,
                self::PAGE_HEIGHT,
                $contentId
            );
        }

        $kids = implode(' ', array_map(fn (int $id): string => $id . ' 0 R', $pageObjectIds));
        $objects[2] = "<< /Type /Pages /Kids [ $kids ] /Count $totalPages >>";
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 $count\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size $count /Root 1 0 R >>\nstartxref\n$xrefOffset\n%%EOF";

        return $pdf;
    }
}
