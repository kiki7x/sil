<?php

namespace App\Models;

use App\Enums\NegotiationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Negotiation extends Model
{
    use HasFactory;

    protected $fillable = [
        'procurement_package_id',
        'vendor_offer_id',
        'vendor_id',
        'initial_amount',
        'negotiated_amount',
        'negotiation_date',
        'negotiation_note',
        'negotiation_file',
        'negotiated_by',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'initial_amount' => 'decimal:2',
            'negotiated_amount' => 'decimal:2',
            'negotiation_date' => 'date',
            'status' => NegotiationStatus::class,
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ProcurementPackage::class, 'procurement_package_id');
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(VendorOffer::class, 'vendor_offer_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function negotiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'negotiated_by');
    }

    public function selectionReport(): HasOne
    {
        return $this->hasOne(SelectionReport::class);
    }
}
