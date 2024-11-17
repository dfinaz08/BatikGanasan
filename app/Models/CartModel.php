<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartModel extends Model
{
    use HasFactory;
    protected $table = 'cart';
    protected $primaryKey = 'id_cart';
    public $incrementing = true;
    protected $keyType = 'integer';
    protected $fillable = ['id','id_barang','status', 'qty', 'sub_total'];

    public function user()
    {
        return $this->hasOne('App\Models\User','id','id'); //kenapa id dan id, karena di tabel users primary nya id dan di tabel cart masih tetap id(sebagai foreign key)
    }
    public function barang()
    {
        return $this->hasOne('App\Models\BarangModel','id_barang','id_barang'); //karena di cart masih (id_barang) sebagai foreign key
    }

    public function pesanan()
    {
        return $this->hasMany('App\Models\PesananModel','id_pesanan','id_pesanan'); //karena di cart masih (id_barang) sebagai foreign key
    }

}
