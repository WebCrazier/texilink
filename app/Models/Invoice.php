<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['association_id', 'amount', 'status', 'type'];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }
}
