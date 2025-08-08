<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Projek extends Model
{
    use HasFactory;

    protected $table = 'projek';

    protected $fillable = [
        'nama_project',
        'deskripsi',
        'link_project',
        'foto', // tambahkan ini untuk menyimpan path gambar
    ];

    public $timestamps = true;
}
