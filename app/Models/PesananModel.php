<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $fillable = [
        'qty',
        'id',
        'id_cart',
        'id_order',
        'total_harga',
        'tanggal_pesanan',
        'qty',
        'status',
        'id_custom'
    ];
    public $timestamps = false;

    public function cart()
    {
        return $this->belongsTo('App\Models\Cart','id_cart','id_cart');
        // Menunjukkan bahwa satu kategori dapat memiliki banyak barang
    }
    public function user()
    {
        return $this->belongsTo(User::class,'id');
    }
    public function custom()
    {
        return $this->belongsTo(CustomProdukModel::class,'id_custom');
    }
    public function barang()
    {
        return $this->belongsTo(    BarangModel::class,'id_barang','id_barang');
    }

}
