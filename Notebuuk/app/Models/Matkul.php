<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matkul extends Model
{
    protected $table = 'matkul';
    protected $primaryKey = 'id_mk';

    protected $fillable = ['nama_matkul'];

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'id_mk', 'id_mk');
    }
}
