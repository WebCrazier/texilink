<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Association extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', // Make sure to include user_id in fillable attributes
        'name',
        'association_code',
        'type',
        'address',
        'city',
        'province',
        'executive_committee',
        'admin_staff',
        'operation_staff',
        'routes',
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'association_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
