<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'association_id',
        'owner_id',
        'vehicle_id',
        'make',
        'model',
        'color',
        'number_plate',
        'vin_number',
        'engine_number',
        'license_disc_expiry',
        'operator_license_expiry',
        'linked_associations',
        'problem_description', // Add this line
        'status',
        'status_changed_at',
        'year_model',             // New field
        'carry_load_capacity',    // New field
        'fuel_type',   
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function association()
    {
        return $this->belongsTo(Association::class);
    }
}
