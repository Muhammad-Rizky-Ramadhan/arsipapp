<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KGB extends Model
{
    // use HasFactory;
    protected $table = 'kgb';
    protected $fillable = [
    'pegawai_id',
    'tanggal',
    'file_id',
    'link_drive'
    ];

}
