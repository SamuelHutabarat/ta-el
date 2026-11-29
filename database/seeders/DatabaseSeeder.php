<?php

namespace Database\Seeders;

use App\Models\BelanjaBahan;
use App\Models\DetailTransaksi;
use App\Models\KritikSaran;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Promosi;
use App\Models\Transaksi;
use App\Models\TutupBuku;
use App\Models\User;
use App\Support\Periode;
use App\Support\RingkasanPeriode;
use App\Support\Username;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Akun staf: 1 owner dan 2 kasir (tidak pernah menjadi member)
        $owner = User::create([
            'name' => 'Owner TKP',
            'email' => 'owner@tkp.com',
            'password' => $password,
            'role' => 'owner',
        ]);

        $kasirs = [
            User::create(['name' => 'Owit', 'email' => 'owit@tkp.com', 'password' => $password, 'role' => 'kasir']),
            User::create(['name' => 'Tantri', 'email' => 'tantri@tkp.com', 'password' => $password, 'role' => 'kasir']),
        ];

        // 2. Member: login memakai username (tanpa email)
        $daftarMember = [
            ['nama' => 'Budi Sudrajat', 'no_telp' => '081234567890', 'status' => 'Gold', 'poin' => 120, 'total' => 1500000, 'gabung' => Carbon::now()->subMonths(6), 'lahir' => Carbon::now()->addDays(5)->subYears(28)],
            ['nama' => 'Samuel', 'no_telp' => '081298765432', 'status' => 'Gold', 'poin' => 95, 'total' => 1250000, 'gabung' => Carbon::now()->subYear()->addDays(12), 'lahir' => Carbon::now()->addDays(60)->subYears(30)],
            ['nama' => 'Siti Aminah', 'no_telp' => '081987654321', 'status' => 'Silver', 'poin' => 45, 'total' => 650000, 'gabung' => Carbon::now()->subMonths(3), 'lahir' => Carbon::now()->addDays(20)->subYears(31)],
            ['nama' => 'Dewi Sartika', 'no_telp' => '087812349999', 'status' => 'Silver', 'poin' => 55, 'total' => 580000, 'gabung' => Carbon::now()->subMonths(2), 'lahir' => Carbon::now()->addDays(10)->subYears(26)],
            ['nama' => 'Rudi Hermawan', 'no_telp' => '08561234567', 'status' => 'Bronze', 'poin' => 15, 'total' => 180000, 'gabung' => Carbon::now()->subMonth(), 'lahir' => null],
            ['nama' => 'Ahmad Dani', 'no_telp' => '081377889900', 'status' => 'Bronze', 'poin' => 10, 'total' => 120000, 'gabung' => Carbon::now()->subWeeks(2), 'lahir' => null],
        ];

        $allMembers = [];
        foreach ($daftarMember as $i => $m) {
            $user = User::create([
                'name' => $m['nama'],
                'username' => Username::dariNama($m['nama']),
                'email' => null,
                'no_telp' => $m['no_telp'],
                'password' => $password,
                'role' => 'pelanggan',
            ]);

            $allMembers[] = Pelanggan::create([
                'user_id' => $user->id,
                'kode_pelanggan' => 'PLG-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'nama' => $m['nama'],
                'no_telp' => $m['no_telp'],
                'poin' => $m['poin'],
                'status_member' => $m['status'],
                'total_belanja' => $m['total'],
                'tanggal_lahir' => $m['lahir']?->toDateString(),
                'tanggal_bergabung' => $m['gabung']->toDateString(),
            ]);
        }

        // Member offline: didaftarkan di kasir, belum punya akun login
        $memberOffline = [
            ['nama' => 'Rina Marlina', 'no_telp' => '081222333444', 'status' => 'Silver', 'poin' => 62, 'total' => 720000, 'gabung' => Carbon::now()->subMonths(4), 'lahir' => Carbon::now()->addDays(25)->subYears(24)],
            ['nama' => 'Joko Prasetyo', 'no_telp' => '085711122233', 'status' => 'Bronze', 'poin' => 20, 'total' => 210000, 'gabung' => Carbon::now()->subWeeks(6), 'lahir' => null],
        ];

        foreach ($memberOffline as $m) {
            $allMembers[] = Pelanggan::create([
                'user_id' => null,
                'kode_pelanggan' => Pelanggan::kodeBerikutnya(),
                'nama' => $m['nama'],
                'no_telp' => $m['no_telp'],
                'poin' => $m['poin'],
                'status_member' => $m['status'],
                'total_belanja' => $m['total'],
                'tanggal_lahir' => $m['lahir']?->toDateString(),
                'tanggal_bergabung' => $m['gabung']->toDateString(),
            ]);
        }

        // 3. Seed Produk
        $produkData = [
            [
                'nama_produk' => 'Espresso Double',
                'kategori' => 'Kopi',
                'harga' => 15000.00,
                'deskripsi' => 'Ekstrak kopi murni yang pekat dan kuat dari biji kopi pilihan.',
                'stok' => 99,
                'gambar' => 'uploads/produk/1794565623_espresso_double.jpg',
            ],
            [
                'nama_produk' => 'Kopi Susu TKP (Signature)',
                'kategori' => 'Kopi',
                'harga' => 22000.00,
                'deskripsi' => 'Espresso dengan susu segar hangat, krimer nabati, dan sirup gula aren khas TKP.',
                'stok' => 150,
                'gambar' => 'uploads/produk/1794565765_kopi_susu_tkp_(signature).jpg',
            ],
            [
                'nama_produk' => 'Cafe Latte',
                'kategori' => 'Kopi',
                'harga' => 20000.00,
                'deskripsi' => 'Satu shot espresso dengan susu steam dan foam tipis di atasnya.',
                'stok' => 80,
                'gambar' => 'uploads/produk/1794564783_cafe_latte.jpg',
            ],
            [
                'nama_produk' => 'Cappuccino',
                'kategori' => 'Kopi',
                'harga' => 20000.00,
                'deskripsi' => 'Espresso dengan porsi susu steam dan foam tebal seimbang.',
                'stok' => 75,
                'gambar' => 'uploads/produk/1794565178_cappuccino.jpg',
            ],
            [
                'nama_produk' => 'Americano',
                'kategori' => 'Kopi',
                'harga' => 18000.00,
                'deskripsi' => 'Espresso shot yang diencerkan dengan air panas.',
                'stok' => 120,
                'gambar' => 'uploads/produk/1794564621_americano.jpg',
            ],
            [
                'nama_produk' => 'Matcha Latte Premium',
                'kategori' => 'Non-Kopi',
                'harga' => 24000.00,
                'deskripsi' => 'Matcha bubuk asli Jepang berpadu dengan susu segar lembut.',
                'stok' => 60,
                'gambar' => 'uploads/produk/1794565828_matcha_latte_premium.jpg',
            ],
            [
                'nama_produk' => 'Chocolate Signature',
                'kategori' => 'Non-Kopi',
                'harga' => 23000.00,
                'deskripsi' => 'Cokelat hitam premium pekat dengan susu segar manis.',
                'stok' => 70,
                'gambar' => 'uploads/produk/1794565314_chocolate_signature.webp',
            ],
            [
                'nama_produk' => 'Croissant Butter',
                'kategori' => 'Makanan',
                'harga' => 18000.00,
                'deskripsi' => 'Pastry khas Perancis bertekstur renyah di luar dan lembut di dalam dengan mentega berkualitas.',
                'stok' => 30,
                'gambar' => 'uploads/produk/1794565489_croissant_butter.webp',
            ],
            [
                'nama_produk' => 'French Fries Spicy',
                'kategori' => 'Cemilan',
                'harga' => 16000.00,
                'deskripsi' => 'Kentang goreng renyah bumbu pedas manis gurih.',
                'stok' => 45,
                'gambar' => 'uploads/produk/1794565695_french_fries_spicy.jpg',
            ],
            [
                'nama_produk' => 'Red Velvet Slice',
                'kategori' => 'Cemilan',
                'harga' => 25000.00,
                'deskripsi' => 'Kue red velvet lembut dengan cream cheese lezat di tiap lapisannya.',
                'stok' => 20,
                'gambar' => 'uploads/produk/1794565896_red_velvet_slice.jpg',
            ],
        ];

        // Menu lainnya (nama, harga, dan deskripsi mengikuti add_menu.php):
        // [nama, kategori, harga, stok, foto, deskripsi]. Beberapa stok sengaja menipis.
        $menuLain = [
            ['Spanish Coffee', 'Kopi', 22000, 60, '1794568406_spanish_coffee.jpg', 'Kopi ala Spanyol dengan sentuhan condensed milk yang manis dan creamy.'],
            ['Oreo Cheese Latte', 'Kopi', 23000, 55, '1794568244_oreo_cheese_latte.jpg', 'Latte dengan topping Oreo crumble dan cream cheese yang gurih manis.'],
            ['Regal Vanilla Latte', 'Kopi', 23000, 6, '1794568327_regal_vanilla_latte.jpg', 'Latte premium dengan aroma vanilla Regal yang elegan dan mewah.'],
            ['Long Black', 'Kopi', 15000, 90, '1794568066_long_black.jpg', 'Espresso yang dituang di atas air panas, menjaga crema dan aroma kopi yang kuat.'],
            ['Hazelnut Latte', 'Kopi', 22000, 65, '1794567470_hazelnut_latte.webp', 'Latte dengan sirup hazelnut yang nutty dan aromatic, favorit para coffee lover.'],
            ['Caramello Latte', 'Kopi', 22000, 70, '1794567217_caramello_latte.jpg', 'Latte dengan caramel sauce yang manis dan buttery, cocok untuk sweet tooth.'],
            ['Choco Latte', 'Kopi', 22000, 60, '1794567285_choco_latte.webp', 'Perpaduan espresso dan cokelat premium yang rich dan indulgent.'],
            ['Avocado Latte', 'Kopi', 22000, 35, '1794567108_avocado_latte.jpg', 'Latte unik dengan alpukat segar yang creamy dan menyegarkan.'],
            ['Coffee Beer', 'Kopi', 18000, 8, '1794567380_coffee_beer.jfif', 'Kopi segar dengan sensasi sparkling ala beer, non-alkohol dan refreshing.'],
            ['Lime Sparkling Coffee', 'Kopi', 23000, 40, '1794567989_lime_sparkling_coffee.jpg', 'Kopi dengan perasan lime dan soda sparkling, segar dan unik untuk dicoba.'],
            ['Matcha Fusion Latte', 'Non-Kopi', 22000, 45, '1794568120_matcha_fusion_latte.jpeg', 'Matcha Jepang premium yang di-fusion dengan susu segar, creamy dan earthy.'],
            ['Ice Lychee Yakult Tea', 'Non-Kopi', 20000, 50, '1794567529_ice_lychee_yakult_tea.jpg', 'Teh segar dengan lychee dan Yakult, manis asam yang menyegarkan.'],
            ['Jasmine Tea', 'Non-Kopi', 15000, 100, '1794567704_jasmine_tea.jpg', 'Teh melati klasik yang harum dan menenangkan, disajikan hangat atau dingin.'],
            ['Strawberry Smoothie', 'Non-Kopi', 22000, 30, '1794568493_strawberry_smoothie.webp', 'Smoothie strawberry segar yang fruity dan creamy, cocok untuk hari panas.'],
            ['Lemon Milk Tea', 'Non-Kopi', 18000, 55, '1794567904_lemon_milk_tea.webp', 'Milk tea dengan perasan lemon segar yang memberikan sensasi citrusy dan creamy.'],
            ['Jasmine Milk Tea', 'Non-Kopi', 18000, 60, '1794567626_jasmine_milk_tea.webp', 'Milk tea dengan aroma melati yang harum dan rasa teh yang smooth.'],
            ['Thai Tea', 'Non-Kopi', 15000, 85, '1794568556_thai_tea.jpg', 'Teh Thailand yang manis dan creamy dengan warna oranye khas yang menggoda.'],
        ];

        foreach ($menuLain as [$nama, $kategori, $harga, $stok, $foto, $deskripsi]) {
            $produkData[] = [
                'nama_produk' => $nama,
                'kategori' => $kategori,
                'harga' => $harga,
                'deskripsi' => $deskripsi,
                'stok' => $stok,
                'gambar' => 'uploads/produk/'.$foto,
            ];
        }

        $produkModels = [];
        foreach ($produkData as $data) {
            $produkModels[] = Produk::create($data);
        }


        // 4. Seed Promosi
        Promosi::create([
            'nama_promo' => 'Diskon Awal Tahun TKP',
            'kode_promo' => 'TKPAWAL10',
            'deskripsi' => 'Potongan 10% untuk semua pembelian menu kopi, khusus pelanggan terdaftar.',
            'diskon_persen' => 10,
            'diskon_nominal' => 0.00,
            'minimal_transaksi' => 30000.00,
            'poin_dibutuhkan' => 0,
            'tanggal_mulai' => Carbon::now()->subMonths(1),
            'tanggal_selesai' => Carbon::now()->addMonths(2),
            'status' => true,
        ]);

        Promosi::create([
            'nama_promo' => 'Klaim Kopi Susu Free',
            'kode_promo' => 'TKPFREEPOIN',
            'deskripsi' => 'Tukarkan 50 poin reward kamu dengan 1 cup Kopi Susu TKP gratis!',
            'diskon_persen' => 0,
            'diskon_nominal' => 22000.00,
            'minimal_transaksi' => 22000.00,
            'poin_dibutuhkan' => 50,
            'tanggal_mulai' => Carbon::now()->subMonths(1),
            'tanggal_selesai' => Carbon::now()->addMonths(6),
            'status' => true,
        ]);

        Promosi::create([
            'nama_promo' => 'Diskon Khusus Gajian',
            'kode_promo' => 'TKPGAJIAN',
            'deskripsi' => 'Potongan langsung Rp 15.000 dengan minimal belanja Rp 75.000.',
            'diskon_persen' => 0,
            'diskon_nominal' => 15000.00,
            'minimal_transaksi' => 75000.00,
            'poin_dibutuhkan' => 0,
            'tanggal_mulai' => Carbon::now()->subDays(5),
            'tanggal_selesai' => Carbon::now()->addDays(5),
            'status' => true,
        ]);


        // [nama, kode, deskripsi, persen, nominal, minimal, poin, mulai, selesai]
        $promoLain = [
            ['Tukar Poin Croissant Gratis', 'TKPPASTRY', 'Tukarkan 40 poin reward dengan 1 Croissant Butter gratis.', 0, 18000, 18000, 40, Carbon::now()->subWeeks(2), Carbon::now()->addMonths(3)],
            ['Weekend Santai', 'TKPWEEKEND', 'Diskon 5% untuk belanja minimal Rp 50.000 di akhir pekan.', 5, 0, 50000, 0, Carbon::now()->subWeek(), Carbon::now()->addMonth()],
            ['Promo Kemerdekaan', 'TKPMERDEKA', 'Diskon 17% dalam rangka Hari Kemerdekaan.', 17, 0, 45000, 0, Carbon::now()->subMonths(4), Carbon::now()->subMonths(3)],
        ];

        foreach ($promoLain as [$nama, $kode, $deskripsi, $persen, $nominal, $minimal, $poin, $mulai, $selesai]) {
            Promosi::create([
                'nama_promo' => $nama,
                'kode_promo' => $kode,
                'deskripsi' => $deskripsi,
                'diskon_persen' => $persen,
                'diskon_nominal' => $nominal,
                'minimal_transaksi' => $minimal,
                'poin_dibutuhkan' => $poin,
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $selesai,
                'status' => true,
            ]);
        }

        // 5. Seed Transaksi and DetailTransaksi up to TODAY (kanal Offline = datang langsung, Online = pesanan online)
        $paymentMethods = ['Cash', 'QRIS'];
        $trxCounter = 1;

        // Generate transactions for the last 90 days including today
        for ($i = 89; $i >= 0; $i--) {
            $baseDay = Carbon::now()->subDays($i);

            // 3 to 6 transactions per day (hari ini selalu 6 agar kedua kasir punya data)
            $transCount = $i === 0 ? 6 : rand(3, 6);

            foreach ($this->jamTransaksi($baseDay, $transCount) as $trxTime) {
                // 70% chance of registered member, 30% guest walk-in
                $pel = (rand(1, 10) <= 7) ? $allMembers[array_rand($allMembers)] : null;
                $payment = $paymentMethods[array_rand($paymentMethods)];
                $sumber = rand(1, 4) === 1 ? 'Online' : 'Offline';
                $kasir = $kasirs[$trxCounter % 2];

                // Select 1 to 3 random products
                $itemsCount = rand(1, 3);
                $selectedProducts = array_rand($produkModels, $itemsCount);
                if (! is_array($selectedProducts)) {
                    $selectedProducts = [$selectedProducts];
                }

                $totalHarga = 0;
                $details = [];

                foreach ($selectedProducts as $idx) {
                    $prod = $produkModels[$idx];
                    $qty = rand(1, 2);
                    $subtotal = $prod->harga * $qty;
                    $totalHarga += $subtotal;

                    $details[] = [
                        'produk_id' => $prod->id,
                        'jumlah' => $qty,
                        'harga_satuan' => $prod->harga,
                        'subtotal' => $subtotal,
                    ];
                }

                // Member discount by tier + optional points redemption
                $diskon = 0;
                $poinDigunakan = 0;
                if ($pel) {
                    $diskon = $totalHarga * ($pel->diskonPersen() / 100);

                    // Tukar poin hanya bila tagihan masih cukup besar, supaya tidak ada nota Rp 0
                    if (rand(1, 10) > 8 && $pel->poin >= 50 && $totalHarga - $diskon > 22000) {
                        $poinDigunakan = 50;
                        $diskon += 22000.00;
                    }
                }

                $totalAkhir = max(0, $totalHarga - $diskon);
                $totalBayar = 0;
                $kembalian = 0;

                if ($payment === 'Cash') {
                    if ($totalAkhir <= 20000) {
                        $totalBayar = 20000;
                    } elseif ($totalAkhir <= 50000) {
                        $totalBayar = 50000;
                    } elseif ($totalAkhir <= 100000) {
                        $totalBayar = 100000;
                    } else {
                        $totalBayar = ceil($totalAkhir / 50000) * 50000;
                    }
                    $kembalian = $totalBayar - $totalAkhir;
                } else {
                    $totalBayar = $totalAkhir;
                    $kembalian = 0;
                }

                $poinDapat = floor($totalAkhir / config('crm.rupiah_per_poin.'.$sumber));
                $trxCode = 'TRX-'.$trxTime->format('Ymd').'-'.str_pad((string) $trxCounter++, 4, '0', STR_PAD_LEFT);

                $transaksi = Transaksi::create([
                    'kode_transaksi' => $trxCode,
                    'pelanggan_id' => $pel ? $pel->id : null,
                    'user_id' => $kasir->id,
                    'total_harga' => $totalHarga,
                    'diskon' => $diskon,
                    'total_akhir' => $totalAkhir,
                    'total_bayar' => $totalBayar,
                    'kembalian' => $kembalian,
                    'metode_pembayaran' => $payment,
                    'sumber_transaksi' => $sumber,
                    'status_pembayaran' => 'Lunas',
                    'poin_dapat' => $poinDapat,
                    'poin_digunakan' => $poinDigunakan,
                ]);

                // created_at tidak ikut create() (bukan fillable), jadi diisi setelah disimpan.
                $transaksi->forceFill(['created_at' => $trxTime, 'updated_at' => $trxTime])->save();

                foreach ($details as $det) {
                    $det['transaksi_id'] = $transaksi->id;
                    $det['created_at'] = $trxTime;
                    $det['updated_at'] = $trxTime;
                    DetailTransaksi::create($det);
                }
            }
        }

        // 6. Seed modal belanja bahan (12 minggu terakhir)
        $belanjaRutin = [
            ['Biji Kopi Arabika Blend', 'Biji Kopi', 2, 'kg', 240000, 7],
            ['Susu Full Cream', 'Susu & Krimer', 12, 'liter', 204000, 7],
            ['Krimer Nabati', 'Susu & Krimer', 4, 'liter', 150000, 14],
            ['Gula Aren Cair', 'Sirup & Gula', 3, 'liter', 96000, 14],
            ['Bubuk Matcha Jepang', 'Bahan Makanan', 0.5, 'kg', 160000, 21],
            ['Cokelat Blok Premium', 'Bahan Makanan', 1, 'kg', 150000, 21],
            ['Mentega & Tepung (Croissant)', 'Bahan Makanan', 2, 'paket', 275000, 14],
            ['Kentang Beku', 'Bahan Makanan', 3, 'kg', 90000, 28],
            ['Cup & Tutup Takeaway', 'Kemasan', 1, 'pak', 85000, 28],
        ];

        foreach ($belanjaRutin as [$nama, $kategori, $jumlah, $satuan, $harga, $intervalHari]) {
            for ($offset = 0; $offset <= 84; $offset += $intervalHari) {
                BelanjaBahan::create([
                    'tanggal' => Carbon::today()->subDays(84 - $offset)->toDateString(),
                    'nama_bahan' => $nama,
                    'kategori' => $kategori,
                    'jumlah' => $jumlah,
                    'satuan' => $satuan,
                    'harga_total' => $harga,
                    'user_id' => $owner->id,
                ]);
            }
        }

        // 7. Seed kritik & saran (urut dari yang terlama; sebagian sudah dibalas owner)
        // [indeks member, jenis, hari lalu, isi, balasan]
        $masukan = [
            [0, 'Saran', 12, 'Mohon tambahkan pilihan susu oat untuk semua menu kopi.', 'Terima kasih sarannya, Mas Budi. Susu oat sedang kami siapkan dan segera tersedia.'],
            [2, 'Kritik', 9, 'Antrian saat jam makan siang cukup panjang, mohon kasir ditambah.', 'Mohon maaf atas ketidaknyamanannya, Mbak Siti. Jam makan siang sekarang dijaga dua kasir.'],
            [3, 'Saran', 6, 'Kursi di area luar sebaiknya diberi peneduh.', null],
            [1, 'Saran', 4, 'Tolong sediakan colokan listrik tambahan di meja dekat jendela.', 'Siap, colokan tambahan akan kami pasang minggu depan.'],
            [4, 'Kritik', 2, 'Es di Thai Tea terlalu banyak, rasanya jadi cepat hambar.', null],
            [5, 'Saran', 1, 'Semoga ada promo khusus mahasiswa di hari biasa.', null],
        ];

        foreach ($masukan as [$indeks, $jenis, $hariLalu, $isi, $balasan]) {
            $dikirim = Carbon::now()->subDays($hariLalu);
            $dibalas = $balasan ? $dikirim->copy()->addHours(3) : null;

            KritikSaran::create(['pelanggan_id' => $allMembers[$indeks]->id, 'jenis' => $jenis, 'isi' => $isi])
                ->forceFill([
                    'balasan' => $balasan,
                    'dibalas_pada' => $dibalas,
                    'dibalas_oleh' => $balasan ? $owner->id : null,
                    'created_at' => $dikirim,
                    'updated_at' => $dibalas ?? $dikirim,
                ])->save();
        }

        // 8. Seed riwayat tutup buku. Periode terbaru (kemarin, minggu lalu, bulan lalu)
        // sengaja dibiarkan terbuka agar proses tutup buku bisa diperagakan.
        $this->tutupBuku($owner, 'bulanan', Carbon::today()->startOfMonth()->subMonths(2));
        $this->tutupBuku($owner, 'mingguan', Carbon::today()->subWeeks(4), dibukaKembali: true);
        $this->tutupBuku($owner, 'mingguan', Carbon::today()->subWeeks(3));
        $this->tutupBuku($owner, 'mingguan', Carbon::today()->subWeeks(2));
        $this->tutupBuku($owner, 'harian', Carbon::today()->subDays(2));
    }

    /**
     * Jam-jam transaksi pada satu hari, urut dari pagi, tidak pernah melewati saat ini.
     *
     * @return array<int, Carbon>
     */
    private function jamTransaksi(Carbon $hari, int $jumlah): array
    {
        $buka = $hari->copy()->setTime(8, 0);
        $tutup = $hari->copy()->setTime(21, 59);

        if ($tutup->isFuture()) {
            $tutup = Carbon::now();
            // Sebelum jam buka: sebar sejak tengah malam supaya tetap tercatat hari ini.
            $buka = $buka->lt($tutup) ? $buka : $hari->copy()->startOfDay();
        }

        $jam = [];

        for ($n = 0; $n < $jumlah; $n++) {
            $jam[] = Carbon::createFromTimestamp(rand($buka->timestamp, $tutup->timestamp), $buka->timezone);
        }

        sort($jam);

        return $jam;
    }

    private function tutupBuku(User $owner, string $tipe, Carbon $acuan, bool $dibukaKembali = false): void
    {
        $rentang = Periode::dari($tipe, $acuan);
        $ringkasan = RingkasanPeriode::hitung($rentang['mulai'], $rentang['selesai']);
        $ditutup = $rentang['selesai']->copy()->addDay()->setTime(8, 30);

        TutupBuku::create([
            'tipe' => Periode::TIPE[$tipe],
            'periode_mulai' => $rentang['mulai']->toDateString(),
            'periode_selesai' => $rentang['selesai']->toDateString(),
            'total_penjualan' => $ringkasan['omset'],
            'total_transaksi' => $ringkasan['transaksi'],
            'total_diskon' => $ringkasan['diskon'],
            'total_modal' => $ringkasan['modal'],
            'laba_kotor' => $ringkasan['laba'],
            'ditutup_oleh' => $owner->id,
            'ditutup_at' => min($ditutup, Carbon::now()),
            'dibuka_oleh' => $dibukaKembali ? $owner->id : null,
            'dibuka_at' => $dibukaKembali ? min($ditutup->copy()->addDay(), Carbon::now()) : null,
        ]);
    }
}
