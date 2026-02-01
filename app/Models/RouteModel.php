<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteModel extends Model
{
    use HasFactory;

    protected $table = 'rute';
    protected $primaryKey = 'id_rute';

    protected $fillable = [
        'id_transportasi',
        'nama_rute',
        'jalur_geojson',
        'deskripsi',
        'created_by',
        'updated_by',
    ];

    public function transportasi() {
        return $this->belongsTo(TransportasiModel::class, 'id_transportasi', 'id_transportasi');
    }

    public function halte() {
        return $this->hasMany(HalteModel::class, 'id_rute', 'id_rute');
    }
}