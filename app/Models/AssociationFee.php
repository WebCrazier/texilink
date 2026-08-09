<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationFee extends Model
{
    use HasFactory;
    protected $fillable = [
        'association_id',
        'fee_type_id',
        'amount',
        'payment_frequency',
        'start_date',
        'last_generated_date',
        'payment_method',
        'payment_status',
        'paid_at',
    ];

    // Define relationships
    public function association()
    {
        return $this->belongsTo(Association::class, 'association_id');
    }

    public function feeType()
    {
        return $this->belongsTo(FeeType::class, 'fee_type_id');
    }
}
