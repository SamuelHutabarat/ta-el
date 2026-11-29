<?php

namespace App\Support;

class GambarProduk
{
    /** Sisi terpanjang foto menu (px). Foto ditampilkan paling besar sekitar 400 px. */
    public const SISI_MAKS = 800;

    private const KUALITAS = 80;

    /**
     * Kecilkan foto di tempat (nama & format tetap) supaya halaman menu dan POS ringan.
     * File dibiarkan apa adanya bila sudah kecil, formatnya tidak didukung, atau gagal diproses.
     */
    public static function kompres(string $path, int $sisiMaks = self::SISI_MAKS): bool
    {
        $info = @getimagesize($path);

        if (! $info || ! function_exists('imagecreatetruecolor')) {
            return false;
        }

        [$lebar, $tinggi, $tipe] = $info;
        $skala = $sisiMaks / max($lebar, $tinggi);

        $penulis = match ($tipe) {
            IMAGETYPE_JPEG => 'imagejpeg',
            IMAGETYPE_PNG => 'imagepng',
            IMAGETYPE_WEBP => 'imagewebp',
            default => null,
        };

        // Foto kecil dengan ukuran file wajar tidak perlu diproses ulang.
        if (! $penulis || ! function_exists($penulis) || ($skala >= 1 && filesize($path) <= 200 * 1024)) {
            return false;
        }

        // Foto kamera ponsel butuh memori besar saat dibuka (sekitar 5 byte per piksel).
        $batas = ini_parse_quantity((string) ini_get('memory_limit'));
        $butuh = memory_get_usage() + (int) ($lebar * $tinggi * 5 * 1.5);

        if ($batas > 0 && $butuh > $batas) {
            ini_set('memory_limit', (string) $butuh);
        }

        $sumber = @imagecreatefromstring((string) file_get_contents($path));

        if (! $sumber) {
            return false;
        }

        $skala = min(1, $skala);
        $lebarBaru = max(1, (int) round($lebar * $skala));
        $tinggiBaru = max(1, (int) round($tinggi * $skala));

        $hasil = imagecreatetruecolor($lebarBaru, $tinggiBaru);
        imagealphablending($hasil, false);
        imagesavealpha($hasil, true);
        imagecopyresampled($hasil, $sumber, 0, 0, 0, 0, $lebarBaru, $tinggiBaru, $lebar, $tinggi);

        if ($tipe === IMAGETYPE_JPEG) {
            $hasil = self::tegakkan($hasil, $path);
        }

        $sementara = $path.'.tmp';
        $berhasil = $tipe === IMAGETYPE_PNG
            ? imagepng($hasil, $sementara, 9)
            : $penulis($hasil, $sementara, self::KUALITAS);

        clearstatcache();

        // Pakai hasil baru hanya jika benar-benar lebih kecil.
        if (! $berhasil || filesize($sementara) >= filesize($path)) {
            @unlink($sementara);

            return false;
        }

        return rename($sementara, $path);
    }

    /**
     * Terapkan orientasi EXIF (foto ponsel) karena metadata itu hilang saat disimpan ulang.
     */
    private static function tegakkan(\GdImage $gambar, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $gambar;
        }

        $orientasi = (int) (@exif_read_data($path)['Orientation'] ?? 1);

        $putar = match ($orientasi) {
            3, 4 => 180,
            5, 6 => -90,
            7, 8 => 90,
            default => 0,
        };

        if ($putar !== 0) {
            $gambar = imagerotate($gambar, $putar, 0) ?: $gambar;
        }

        if (in_array($orientasi, [2, 4, 5, 7], true)) {
            imageflip($gambar, IMG_FLIP_HORIZONTAL);
        }

        return $gambar;
    }
}
