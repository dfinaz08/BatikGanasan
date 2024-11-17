<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'nama_barang',
        'harga_barang',
        'deskripsi',
        'stok',
        'id_kategori', // foreign key to Kategori
        'image',
        'nama_kategori',
    ];

    public $timestamps = false;

    // Relasi ke model Kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriModel::class, 'id_kategori', 'id_kategori');
    }

    public function pesanan()
    {
        return $this->hasMany(PesananModel::class, 'id_pesanan', 'id_pesanan');
    }
    public function cart()
    {
        return $this->hasMany(CartModel::class, 'id_barang', 'id_barang');
    }
}
