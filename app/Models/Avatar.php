<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avatar extends Model
{
    protected $fillable = ['user_id', 'avatar_path'];
    use HasFactory;
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
