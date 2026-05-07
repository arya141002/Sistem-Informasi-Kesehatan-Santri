<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratRekomendasi extends Model
{
    use HasFactory;

    protected $fillable = ['izin_id','nomor_surat','nama_faskes','tanggal_surat','catatan'];

    public function izin()
    {
        return $this->belongsTo(IzinKesehatan::class, 'izin_id');
    }

    public function getSantriAttribute()
    {
        return $this->izin->santri;
    }
}
