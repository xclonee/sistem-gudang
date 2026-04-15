<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $filiable=['customer_id','barang_id','jumlah','harga_jual','tanggal_keluar','keterangan',];

    public function customer()
    {
        return $this->belongsTo (Customer ::Class);
    }

    public function barang()
    {
        return $this->belongsTo (Barang ::Class);
    }
}
