<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangklr extends Model
{
    protected $table = 'barang_keluar';
    protected $primaryKey = 'keluar_id';
    protected $guarded = [];

        public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'barang_id');
    }
}
