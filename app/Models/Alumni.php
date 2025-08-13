<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';
    protected $fillable = ['nama','angkatan','email','pekerjaan','fakultas_id'];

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