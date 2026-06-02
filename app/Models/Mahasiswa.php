<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable('id_prodi', 'NIM', 'nama_mahasiswa')]
#[Table('tb_mahasiswa')]

class Mahasiswa extends Model
{
    /** @use HasFactory<\Database\Factories\MahasiswaFactory> */
    protected $primaryKey = 'id';

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_prodi');
    }

    use HasFactory;
}
