<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class Username
{
    /**
     * Username disimpan huruf kecil tanpa spasi di ujung, jadi login tidak peka huruf besar/kecil.
     */
    public static function normalisasi(?string $username): ?string
    {
        $username = Str::lower(trim((string) $username));

        return $username === '' ? null : $username;
    }

    /**
     * Aturan format & keunikan username (tanpa required/nullable).
     */
    public static function aturan(?int $abaikanUserId = null): array
    {
        return [
            'string',
            'min:3',
            'max:30',
            'regex:/^[a-z0-9._]+$/',
            Rule::unique('users', 'username')->ignore($abaikanUserId),
        ];
    }

    /**
     * Username unik dari nama: "Budi Sudrajat" menjadi "budisudrajat",
     * lalu "budisudrajat2" bila sudah dipakai.
     */
    public static function dariNama(string $nama): string
    {
        $dasar = substr(preg_replace('/[^a-z0-9]/', '', Str::lower(Str::ascii($nama))), 0, 24);

        if (strlen($dasar) < 3) {
            $dasar = 'member'.$dasar;
        }

        $username = $dasar;

        for ($nomor = 2; DB::table('users')->where('username', $username)->exists(); $nomor++) {
            $username = $dasar.$nomor;
        }

        return $username;
    }
}
