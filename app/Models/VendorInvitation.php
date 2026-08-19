<?php

namespace App\Models;

use App\Enums\InvitationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VendorInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'procurement_package_id',
        'vendor_id',
        'invitation_number',
        'invitation_date',
        'invitation_file',
        'response_status',
        'responded_at',
        'invited_by',
    ];

    protected function casts(): array
    {
        return [
            'invitation_date' => 'date',
            'response_status' => InvitationStatus::class,
            'responded_at' => 'datetime',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ProcurementPackage::class, 'procurement_package_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function offer(): HasOne
    {
        return $this->hasOne(VendorOffer::class);
    }
}
