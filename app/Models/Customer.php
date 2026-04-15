<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $filiable=['nama','telepon','email','alamat'];

    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::Class);
    }
}
