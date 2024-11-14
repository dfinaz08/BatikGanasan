<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriModel extends Model
{
    protected $table = 'kategori'; // Nama tabel
    protected $primaryKey = 'id_kategori'; // Primary key

    protected $fillable = [
        'nama_kategori',
    ];

    public $timestamps = false; // Menonaktifkan timestamps jika tidak ada

    // Relasi ke model BarangModel
    public function barang()
    {
        return $this->hasMany(BarangModel::class, 'id_kategori', 'id_kategori');
        // Menunjukkan bahwa satu kategori dapat memiliki banyak barang
    }
}
