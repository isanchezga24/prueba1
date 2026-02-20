<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Autoa extends Model
{
    use HasFactory;
    
    protected $table = 'autoas'; 

    protected $fillable = ['plaka', 'marka', 'modeloa', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}