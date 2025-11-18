<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    protected $table = 'kategori_barang';

    public function data_barang()
    {
        return $this->hasMany(data_barang::class, 'kategori_id');
    }
}
