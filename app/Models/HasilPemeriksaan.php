<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPemeriksaan extends Model
{
    use HasFactory;

    protected $fillable = ['izin_id','diagnosa','tindakan','obat','keterangan'];

    public function izin()
    {
        return $this->belongsTo(IzinKesehatan::class, 'izin_id');
    }
}
