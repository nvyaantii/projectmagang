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

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}