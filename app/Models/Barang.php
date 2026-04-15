<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $filiable=['kode_barang','nama_barang','kategori','satuan','stok','harga_beli','harga_jual'];

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::Class);
    }
}
