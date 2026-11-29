<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KritikSaran extends Model
{
    protected $table = 'kritik_saran';

    public const JENIS = ['Kritik', 'Saran'];

    protected $fillable = [
        'pelanggan_id',
        'nama_pengirim',
        'kode_pengirim',
        'jenis',
        'isi',
        'balasan',
        'dibalas_pada',
        'dibalas_oleh',
    ];

    protected $casts = [
        'dibalas_pada' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (KritikSaran $masukan) {
            if ($masukan->pelanggan) {
                $masukan->nama_pengirim ??= $masukan->pelanggan->nama;
                $masukan->kode_pengirim ??= $masukan->pelanggan->kode_pelanggan;
            }
        });
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function pembalas()
    {
        return $this->belongsTo(User::class, 'dibalas_oleh');
    }

    public function namaPengirim(): string
    {
        return $this->pelanggan?->nama ?? $this->nama_pengirim ?? 'Member tidak terdaftar';
    }

    public function kodePengirim(): ?string
    {
        return $this->pelanggan?->kode_pelanggan ?? $this->kode_pengirim;
    }
}
