<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kritik_saran', function (Blueprint $table) {
            // Salinan identitas pengirim, agar nama & kode tetap tampil walau data member dihapus.
            $table->string('nama_pengirim')->nullable()->after('pelanggan_id');
            $table->string('kode_pengirim', 20)->nullable()->after('nama_pengirim');
            $table->text('balasan')->nullable()->after('isi');
            $table->timestamp('dibalas_pada')->nullable()->after('balasan');
            $table->foreignId('dibalas_oleh')->nullable()->after('dibalas_pada')->constrained('users')->nullOnDelete();
        });

        // Kiriman contoh dari seeder lama tidak punya pengirim: tautkan ke member Dewi Sartika.
        $dewi = DB::table('pelanggan')->where('nama', 'Dewi Sartika')->orderBy('id')->first();

        if ($dewi) {
            DB::table('kritik_saran')
                ->whereNull('pelanggan_id')
                ->where('isi', 'Kursi di area luar sebaiknya diberi peneduh.')
                ->update(['pelanggan_id' => $dewi->id]);
        }

        DB::table('pelanggan')
            ->whereIn('id', DB::table('kritik_saran')->whereNotNull('pelanggan_id')->select('pelanggan_id'))
            ->orderBy('id')
            ->get()
            ->each(function ($pelanggan) {
                DB::table('kritik_saran')->where('pelanggan_id', $pelanggan->id)->update([
                    'nama_pengirim' => $pelanggan->nama,
                    'kode_pengirim' => $pelanggan->kode_pelanggan,
                ]);
            });
    }

    public function down(): void
    {
        Schema::table('kritik_saran', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dibalas_oleh');
            $table->dropColumn(['nama_pengirim', 'kode_pengirim', 'balasan', 'dibalas_pada']);
        });
    }
};
