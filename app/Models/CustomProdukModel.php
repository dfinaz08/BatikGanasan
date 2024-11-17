<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomProdukModel extends Model
{
    protected $table = 'custom'; // Nama tabel
    protected $primaryKey = 'id_custom'; // Primary key

    protected $fillable = [
        'nama',
        'deskripsi',
        'catatan'
    ];
    public $timestamps = false;
    // public $timestamps = false; // Menonaktifkan timestamps jika tidak ada

    // // Relasi ke model BarangModel
    // public function barang()
    // {
    //     return $this->hasMany(BarangModel::class, 'id_kategori', 'id_kategori');
    //     // Menunjukkan bahwa satu kategori dapat memiliki banyak barang
    // }

    public function pesanan()
    {
        return $this->hasMany(PesananModel::class,'id_pesanan','id_pesanan');
    }
}
