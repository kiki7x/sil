<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SelectionReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'procurement_package_id',
        'negotiation_id',
        'vendor_id',
        'bahp_number',
        'bahp_date',
        'final_amount',
        'bahp_file',
        'issued_by',
    ];

    protected function casts(): array
    {
        return [
            'bahp_date' => 'date',
            'final_amount' => 'decimal:2',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ProcurementPackage::class, 'procurement_package_id');
    }

    public function negotiation(): BelongsTo
    {
        return $this->belongsTo(Negotiation::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class);
    }
}
