<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;

    protected $fillable = ['nis','nama','kelas','asrama','jenis_kelamin','orangtua_id'];

    public function orangtua()
    {
        return $this->belongsTo(User::class, 'orangtua_id');
    }
}
