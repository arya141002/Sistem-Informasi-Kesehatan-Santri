<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lampiran extends Model
{
    use HasFactory;

    protected $fillable = ['izin_id','jenis_lampiran','file_lampiran','keterangan','upload_count','last_uploaded_at'];
    
    protected $casts = [
        'last_uploaded_at' => 'datetime',
    ];

    public function izin()
    {
        return $this->belongsTo(IzinKesehatan::class, 'izin_id');
    }
    
    // Check if maximum uploads reached
    public function isMaxUploadsReached()
    {
        return $this->upload_count >= 3;
    }
    
    // Get remaining upload count
    public function getRemainingUploads()
    {
        return max(0, 3 - $this->upload_count);
    }
    
    // Increment upload count
    public function incrementUploadCount()
    {
        $this->upload_count++;
        $this->last_uploaded_at = now();
        $this->save();
    }
}
