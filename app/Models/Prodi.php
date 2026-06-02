<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;

#[Fillable("nama_prodi", "kode_prodi")]
#[Table('tb_prodi')]

class Prodi extends Model
{
    /** @use HasFactory<\Database\Factories\ProdiFactory> */
    protected $primaryKey = 'id';

    use HasFactory;
}
