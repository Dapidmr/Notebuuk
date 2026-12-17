<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tugas extends Model
{
    protected $table = 'tugas';
    protected $primaryKey = 'id_tugas';

    protected $fillable = ['judul_tugas', 'id_mk', 'deskripsi', 'deadline', 'status'];

    public function matkul(): BelongsTo
    {
        return $this->belongsTo(Matkul::class, 'id_mk', 'id_mk');
    }
}
