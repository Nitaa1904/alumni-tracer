<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alumni extends Model
{

use HasFactory;

    protected $table = 'alumni';
    protected $fillable = [
    'nama',
    'angkatan',
    'email',
    'pekerjaan',
    'fakultas_id',
    'status',
    'perusahaan',
    'jabatan',
    'bidang_pekerjaan',
];

    public function fakultas(): BelongsTo
    {
        return $this->belongsTo(Fakultas::class);
    }

    // util untuk filter berdasarkan fakultas (sesuai requirement Eloquent)
    public static function getByFakultas($fakultasId)
    {
        return static::where('fakultas_id', $fakultasId)->get();
    }
}