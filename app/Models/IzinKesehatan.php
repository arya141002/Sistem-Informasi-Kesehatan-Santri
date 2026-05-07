<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IzinKesehatan extends Model
{
    use HasFactory;

    protected $table = 'izin_kesehatans';
    protected $fillable = ['santri_id','tanggal_izin','keluhan','pengurus_id'];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function pengurus()
    {
        return $this->belongsTo(User::class, 'pengurus_id');
    }
}
