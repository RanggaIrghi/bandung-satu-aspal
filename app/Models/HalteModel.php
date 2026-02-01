<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HalteModel extends Model
{
    use HasFactory;
    protected $table = 'halte';
    protected $primaryKey = 'id_halte';
    protected $fillable = [
        'id_rute',
        'nama_halte',
        'latitude',
        'longitude',
        'urutan',
    ];
}
