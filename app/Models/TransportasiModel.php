<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportasiModel extends Model
{
    use HasFactory;

    protected $table = 'transportasi';
    protected $primaryKey = 'id_transportasi';

    protected $fillable = [
        'nama',
        'kode_warna',
        'tipe',
        'jam_operasional',
        'pembayaran',
        'tarif_umum',
        'tarif_khusus',
        'created_by',
        'updated_by',
    ];

    public function rute() {
        return $this->hasOne(RouteModel::class, 'id_transportasi', 'id_transportasi');
    }
}
