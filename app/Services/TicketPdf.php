<?php
namespace App\Services;

use App\Models\Booking;

/**
 * Generator PDF tiket reservasi tanpa library eksternal (PDF 1.4 murni).
 * Menggunakan palet warna Rumah Ilmu: navy (#172047), biru tinta (#2f45c5), dan kuning (#ffd84d).
 */
class TicketPdf
{
    private const PAGE_WIDTH = 595.28;
    private const PAGE_HEIGHT = 841.89;

    /** Menghasilkan biner PDF tiket untuk satu pemesanan. */
    public function generate(Booking $booking, string $nomorTiket): string
    {
        $c = '';

        // Latar halaman lembut
        $c .= $this->fillRect(0, 0, self::PAGE_WIDTH, self::PAGE_HEIGHT, '#f3f5fd');

        // Koordinat kartu tiket utama (di tengah halaman A4)
        $cardX = 48;
        $cardW = self::PAGE_WIDTH - ($cardX * 2); // 499.28 pt
        $cardTop = 788;

        // Data baris tabel tiket
        $pembayaran = ucfirst((string) $booking->status_bayar);
        if (!empty($booking->metode_bayar)) {
            $pembayaran .= ' (' . ucfirst((string) $booking->metode_bayar) . ')';
        }

        $namaProgram = $booking->program
            ? $booking->program->nama . ' (' . $booking->program->jenjang . ')'
            : '-';

        $rows = [
            ['No. Tiket', $nomorTiket, false],
            ['Nama Lengkap', (string) ($booking->nama_pemesan ?: ($booking->user->name ?? '-')), false],
            ['Asal Sekolah', (string) ($booking->asal_sekolah ?: '-'), false],
            ['Nomor HP', (string) ($booking->no_hp ?: '-'), false],
            ['Alamat', (string) ($booking->alamat ?: '-'), false],
            ['Program', $namaProgram, false],
            ['Jadwal Mulai', (string) $booking->tanggal_mulai . ', pukul ' . (string) $booking->waktu, false],
            ['Total Tagihan', 'Rp' . number_format((float) $booking->harga, 0, ',', '.'), true],
            ['Status Pesanan', ucfirst((string) $booking->status), false],
            ['Pembayaran', $pembayaran, false],
        ];

        // Hitung tinggi dinamis tabel agar teks panjang terbungkus rapi
        $labelW = 145;
        $valueX = $cardX + 24 + $labelW;
        $valueW = $cardW - 48 - $labelW;
        $rowHeights = [];
        $totalTableH = 0;

        foreach ($rows as $row) {
            $lines = $this->wrapText($row[1], $valueW - 18, 10.5);
            $h = max(30, 14 + count($lines) * 14);
            $rowHeights[] = ['lines' => $lines, 'height' => $h];
            $totalTableH += $h;
        }

        $headerH = 104;
        $introH = 68;
        $noticeH = 56;
        $footerH = 38;
        $cardH = $headerH + $introH + $totalTableH + 22 + $noticeH + 24 + $footerH;
        $cardBottom = $cardTop - $cardH;

        // Bayangan tipis kartu
        $c .= $this->fillRect($cardX + 4, $cardBottom - 4, $cardW, $cardH, '#dfe4f7');

        // Badan kartu putih + border halus
        $c .= $this->fillRect($cardX, $cardBottom, $cardW, $cardH, '#ffffff');
        $c .= $this->strokeRect($cardX, $cardBottom, $cardW, $cardH, '#d5dcf4', 1);

        // Header navy + blok biru tinta di sisi kanan
        $headerBottom = $cardTop - $headerH;
        $c .= $this->fillRect($cardX, $headerBottom, $cardW, $headerH, '#172047');
        $c .= $this->fillRect($cardX + $cardW - 168, $headerBottom, 168, $headerH, '#2f45c5');

        // Garis aksen kuning stabilo di bawah header
        $c .= $this->fillRect($cardX, $headerBottom - 6, $cardW, 6, '#ffd84d');

        // Judul brand di header kiri
        $c .= $this->text($cardX + 24, $cardTop - 46, 'RUMAH ILMU', 'F2', 22, '#ffffff');
        $c .= $this->text($cardX + 24, $cardTop - 68, 'Belajar lebih paham, nilai naik', 'F1', 10.5, '#ffe08a');

        // Badge nomor tiket di header kanan
        $badgeW = 128;
        $badgeH = 38;
        $badgeX = $cardX + $cardW - $badgeW - 20;
        $badgeY = $headerBottom + 33;
        $c .= $this->fillRect($badgeX, $badgeY, $badgeW, $badgeH, '#ffd84d');
        $c .= $this->text($badgeX + 12, $badgeY + 23, 'NOMOR TIKET', 'F2', 7.5, '#172047');
        $c .= $this->text($badgeX + 12, $badgeY + 9, $nomorTiket, 'F2', 14, '#172047');

        // Subjudul bukti reservasi
        $introTop = $headerBottom - 6;
        $c .= $this->text($cardX + 24, $introTop - 32, 'Bukti Reservasi Program Belajar', 'F2', 15, '#172047');
        $c .= $this->text($cardX + 24, $introTop - 50, 'Simpan tiket ini sebagai bukti pendaftaran les di Rumah Ilmu.', 'F1', 9.5, '#59658c');

        // Tabel detail pemesanan
        $tableX = $cardX + 24;
        $tableW = $cardW - 48;
        $y = $introTop - $introH;

        foreach ($rows as $i => $row) {
            $meta = $rowHeights[$i];
            $h = $meta['height'];
            $yNext = $y - $h;

            $bg = $row[2] ? '#e8ecfd' : ($i % 2 === 0 ? '#f8faff' : '#ffffff');
            $c .= $this->fillRect($tableX, $yNext, $tableW, $h, $bg);
            $c .= $this->strokeRect($tableX, $yNext, $tableW, $h, '#dde3f5', 0.6);

            // Label di kolom kiri
            $c .= $this->text($tableX + 12, $y - 19, $row[0], 'F2', 10, '#172047');

            // Nilai di kolom kanan (mendukung multi-baris)
            $font = $row[2] ? 'F2' : 'F1';
            $color = $row[2] ? '#2f45c5' : '#172047';
            $size = $row[2] ? 11.5 : 10.5;
            foreach ($meta['lines'] as $lineIndex => $line) {
                $lineY = $y - 19 - ($lineIndex * 14);
                $c .= $this->text($valueX + 6, $lineY, $line, $font, $size, $color);
            }

            $y = $yNext;
        }

        // Kotak informasi pembayaran
        $noticeY = $y - 22 - $noticeH;
        $c .= $this->fillRect($tableX, $noticeY, $tableW, $noticeH, '#fff9e0');
        $c .= $this->strokeRect($tableX, $noticeY, $tableW, $noticeH, '#ffd84d', 1);
        $c .= $this->fillRect($tableX, $noticeY, 5, $noticeH, '#ffd84d');

        $c .= $this->text($tableX + 16, $noticeY + 35, 'Catatan Penting:', 'F2', 9.5, '#172047');
        $c .= $this->text($tableX + 16, $noticeY + 21, 'Pembayaran dapat dilakukan setelah admin menerima pesanan.', 'F1', 9.5, '#4b567d');
        $c .= $this->text($tableX + 16, $noticeY + 8, 'Dicetak pada: ' . now()->format('d/m/Y H:i'), 'F1', 8.5, '#59658c');

        // Footer kartu tiket
        $c .= $this->fillRect($cardX, $cardBottom, $cardW, $footerH, '#e8ecfd');
        $c .= $this->text($cardX + 24, $cardBottom + 15, 'Rumah Ilmu  |  Tiket resmi reservasi bimbingan belajar', 'F1', 9, '#59658c');

        return $this->buildPdfDocument($c);
    }

    /** Merakit objek PDF 1.4 lengkap beserta tabel xref. */
    private function buildPdfDocument(string $contentStream): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
                self::PAGE_WIDTH,
                self::PAGE_HEIGHT
            ),
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            6 => "<< /Length " . strlen($contentStream) . " >>\nstream\n" . $contentStream . "\nendstream",
        ];

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "$id 0 obj\n$body\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 $count\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size $count /Root 1 0 R >>\n";
        $pdf .= "startxref\n$xrefOffset\n%%EOF\n";

        return $pdf;
    }

    private function fillRect(float $x, float $y, float $w, float $h, string $hex): string
    {
        return sprintf("%s rg %.2F %.2F %.2F %.2F re f\n", $this->hexToRgb($hex), $x, $y, $w, $h);
    }

    private function strokeRect(float $x, float $y, float $w, float $h, string $hex, float $lineWidth): string
    {
        return sprintf("%s RG %.2F w %.2F %.2F %.2F %.2F re S\n", $this->hexToRgb($hex), $lineWidth, $x, $y, $w, $h);
    }

    private function text(float $x, float $y, string $text, string $font, float $size, string $hex): string
    {
        $escaped = $this->escapePdfText($text);
        return sprintf("BT %s rg /%s %.2F Tf %.2F %.2F Td (%s) Tj ET\n", $this->hexToRgb($hex), $font, $size, $x, $y, $escaped);
    }

    private function hexToRgb(string $hex): string
    {
        $h = ltrim($hex, '#');
        $r = hexdec(substr($h, 0, 2)) / 255;
        $g = hexdec(substr($h, 2, 2)) / 255;
        $b = hexdec(substr($h, 4, 2)) / 255;
        return sprintf('%.3F %.3F %.3F', $r, $g, $b);
    }

    private function escapePdfText(string $text): string
    {
        $clean = str_replace(["\r", "\n", "\t"], ' ', $text);
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $clean);
        if ($converted !== false) {
            $clean = $converted;
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
    }

    /** Membungkus teks panjang berdasarkan perkiraan lebar font Helvetica. */
    private function wrapText(string $text, float $maxWidthPt, float $fontSize): array
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        if ($clean === '') {
            return ['-'];
        }

        // Estimasi konservatif lebar rata-rata huruf Helvetica (~0.53em)
        $maxChars = max(12, (int) floor($maxWidthPt / ($fontSize * 0.53)));
        return explode("\n", wordwrap($clean, $maxChars, "\n", true));
    }
}
