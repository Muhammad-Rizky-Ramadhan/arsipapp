<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SKPangkat extends Model
{
    // use HasFactory;
    protected $table = 'sk_pangkat';
    protected $fillable = [
    'pegawai_id',
    'tanggal',
    'file_id',
    'link_drive'
    ];
}
