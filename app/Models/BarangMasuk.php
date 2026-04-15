<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $filiable=['supplier_id','barang_id','jumlah','harga_beli','tanggal_masuk','keterangan'];

    public function supplier()
    {
        return $this->belongsTo (Supplier::Class);
    }

        public function barang()
        {
            return $this->belongsaTo (Barang:: Class);
        }
}
