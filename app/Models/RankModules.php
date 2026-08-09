<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankModules extends Model
{
    use HasFactory;

    public function rankMarshal()
    {
        return $this->belongsTo(User::class, 'rank_marshal_id');
        }
}
