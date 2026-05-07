<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogActivity extends Model
{
    use HasFactory;

    protected $fillable = ['izin_id','user_id','aksi'];

    public function izin()
    {
        return $this->belongsTo(IzinKesehatan::class, 'izin_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
