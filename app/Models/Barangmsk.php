<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangmsk extends Model
{
    protected $table = 'barang_masuk';
    protected $primaryKey = 'masuk_id';
    protected $guarded = [];


public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'barang_id');
    }
}