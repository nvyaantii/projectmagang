<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Laporan extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'deskripsi',
        'foto',
        'status',
        'latitude',
        'longitude',
    ];

    // Menangani pemecahan data koma ke array murni PHP untuk Filament v2
    public function getFotoAttribute($value)
    {
        if (empty($value)) {
            return [];
        }

        if (str_starts_with($value, '[') && str_ends_with($value, ']')) {
            return json_decode($value, true);
        }

        return explode(',', $value);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}