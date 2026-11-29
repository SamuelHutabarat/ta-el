{{--
    Kartu member fisik Kopi TKP untuk dicetak (dirender menjadi PDF oleh dompdf).
    Halaman 1 sisi depan, halaman 2 sisi belakang, masing-masing 10 kartu ukuran 90 x 55 mm
    pada kertas A4. Nama, No. HP, dan kotak stempel sengaja kosong untuk diisi tulis tangan.
--}}
@php
    $font = fn (string $file) => 'file://'.resource_path('fonts/kartu/'.$file);
    $ilustrasi = 'data:image/svg+xml;base64,'.base64_encode(file_get_contents(resource_path('images/kartu/rumah-pohon.svg')));

    // Posisi 10 kartu (2 kolom x 5 baris) di tengah A4, dalam mm.
    $posisi = [];
    for ($baris = 0; $baris < 5; $baris++) {
        for ($kolom = 0; $kolom < 2; $kolom++) {
            $posisi[] = ['x' => 15 + $kolom * 90, 'y' => 11 + $baris * 55];
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Member Kopi TKP</title>
    <style>
        @font-face { font-family: 'Gochi Hand'; src: url('{{ $font('GochiHand-Regular.ttf') }}') format('truetype'); }
        @font-face { font-family: 'Yellowtail'; src: url('{{ $font('Yellowtail-Regular.ttf') }}') format('truetype'); }
        @font-face { font-family: 'Montserrat Kartu'; src: url('{{ $font('Montserrat-Medium.ttf') }}') format('truetype'); }
        @font-face { font-family: 'Cabin Kartu'; src: url('{{ $font('Cabin-SemiBold.ttf') }}') format('truetype'); }

        @page { margin: 0; }
        body { margin: 0; padding: 0; color: #141414; }

        .halaman { position: relative; width: 210mm; height: 296mm; overflow: hidden; }
        .ganti-halaman { page-break-after: always; }

        /* Garis tipis di tepi kartu sebagai panduan potong */
        .kartu { position: absolute; width: 90mm; height: 55mm; }
        .tepi { position: absolute; left: 0; top: 0; width: 90mm; height: 55mm; border: 0.2mm solid #b5b5b5; margin: -0.1mm 0 0 -0.1mm; }
        .teks { position: absolute; white-space: nowrap; line-height: 1; }
        .tengah { left: 0; width: 90mm; text-align: center; }

        .tkp { font-family: 'Yellowtail'; font-size: 25pt; color: #7a7a76; right: 8mm; top: 0.4mm; }
        .judul { font-family: 'Gochi Hand'; font-size: 21.5pt; }
        .judul-1 { top: 7.1mm; }
        .judul-2 { top: 14mm; }
        .subjudul { font-family: 'Montserrat Kartu'; font-size: 6.6pt; letter-spacing: 1.1pt; top: 28.4mm; }
        .isian { font-family: 'Cabin Kartu'; font-size: 8pt; left: 39mm; }
        .titik-dua { left: 50mm; }

        .ilustrasi { position: absolute; left: 1.4mm; top: 24.4mm; width: 34mm; height: 24.9mm; }
        .keterangan { font-family: 'Yellowtail'; font-size: 8.4pt; color: #85857f; left: 2mm; width: 34mm; top: 49.4mm; text-align: center; }

        .stempel { position: absolute; left: 3.5mm; top: 3.2mm; border-collapse: collapse; }
        .stempel td { width: 16.35mm; height: 15.9mm; border: 0.3mm solid #1d1d1d; padding: 0; }
    </style>
</head>
<body>
    <div class="halaman ganti-halaman">
        @foreach($posisi as $p)
            <div class="kartu" style="left: {{ $p['x'] }}mm; top: {{ $p['y'] }}mm;">
                <div class="tepi"></div>
                <div class="teks tkp">Tkp</div>
                <div class="teks tengah judul judul-1">Kopi</div>
                <div class="teks tengah judul judul-2">tempat kamu pulang</div>
                <div class="teks tengah subjudul">KARTU TKP</div>
                <div class="teks isian" style="top: 35.6mm;">Nama</div>
                <div class="teks isian titik-dua" style="top: 35.6mm;">:</div>
                <div class="teks isian" style="top: 39.4mm;">No. HP</div>
                <div class="teks isian titik-dua" style="top: 39.4mm;">:</div>
                <img class="ilustrasi" src="{{ $ilustrasi }}" alt="">
                <div class="teks keterangan">Kopi Tempat Kamu Pulang</div>
            </div>
        @endforeach
    </div>

    <div class="halaman">
        @foreach($posisi as $p)
            <div class="kartu" style="left: {{ $p['x'] }}mm; top: {{ $p['y'] }}mm;">
                <div class="tepi"></div>
                <table class="stempel">
                    @for($baris = 0; $baris < 3; $baris++)
                        <tr>
                            @for($kolom = 0; $kolom < 5; $kolom++)
                                <td></td>
                            @endfor
                        </tr>
                    @endfor
                </table>
            </div>
        @endforeach
    </div>
</body>
</html>
