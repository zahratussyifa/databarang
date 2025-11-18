<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Data_Barang extends Model
{
    protected $table = 'data_barangs';

    protected $primaryKey = 'kode_barang';
    public $incrementing = false;
    public $keyType = 'string';
    public $timestamps = false;
   
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'harga',
        'kategori_id'
    ];

    // use hasFactory();

    public function kategori_barang()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
