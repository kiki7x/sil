<?php

namespace App\Models;

use App\Enums\OfferStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VendorOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_invitation_id',
        'vendor_id',
        'procurement_package_id',
        'offer_amount',
        'offer_file',
        'supporting_documents',
        'submitted_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'offer_amount' => 'decimal:2',
            'supporting_documents' => 'array',
            'submitted_at' => 'datetime',
            'status' => OfferStatus::class,
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(VendorInvitation::class, 'vendor_invitation_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ProcurementPackage::class, 'procurement_package_id');
    }

    public function negotiation(): HasOne
    {
        return $this->hasOne(Negotiation::class);
    }
}
