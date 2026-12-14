<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    protected $table = 'workshops';
    protected $primaryKey = 'id_workshop';

    protected $fillable = [
        'gambar',
        'tema',
        'pembicara',
        'lokasi',
        'tanggal',
        'penyelenggara',
    ];
}
