<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
  /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'peminjaman';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        
        'buku_id',
        'anggota_id',
        'tgl_peminjaman',
        'tgl_wajib_kembali',
        'tgl_pengembalian',
        'denda',
        'status',
        
        
        
    ];
    public function buku()
     {
        return  $this->belongsTo(kelolaBukumodel::class);
    }
        public function Anggota()
     {
        return  $this->belongsTo(Anggota::class);
    }
}
