<?php

use App\Support\Username;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable()->after('name')->unique();
        });

        // Akun member lama (sebelumnya login dengan nomor telepon) diberi username dari namanya.
        DB::table('users')
            ->where('role', 'pelanggan')
            ->orderBy('id')
            ->get()
            ->each(function ($user) {
                DB::table('users')->where('id', $user->id)->update(['username' => Username::dariNama($user->name)]);
            });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
