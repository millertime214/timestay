<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdditionalService extends Model
{
    use HasFactory;
    protected $fillable = [
        'vendor_id',
        'status',
        'serial_number',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
