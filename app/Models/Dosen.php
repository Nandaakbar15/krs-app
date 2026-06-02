<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;


#[Table('tb_dosen')]
#[Fillable('kode_dosen', 'nama_dosen')]

class Dosen extends Model
{
    /** @use HasFactory<\Database\Factories\DosenFactory> */

    protected $primaryKey = 'id';

    // SEORANG dosen HAS MANY (memiliki banyak) Matakuliah
    public function matakuliah()
    {
        return $this->hasMany(Matakuliah::class, 'id_dosen', 'id');
    }

    use HasFactory;
}
