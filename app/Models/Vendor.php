<?php

namespace App\Models;

use App\Enums\VendorVerificationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'company_name',
        'director_name',
        'address',
        'phone',
        'email',
        'npwp',
        'nib',
        'ktp_file',
        'deed_file',
        'nib_file',
        'npwp_file',
        'tax_report_file',
        'verification_status',
        'verified_by',
        'verified_at',
        'rejection_note',
    ];

    protected function casts(): array
    {
        return [
            'verification_status' => VendorVerificationStatus::class,
            'verified_at' => 'datetime',
        ];
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('verification_status', VendorVerificationStatus::Verified);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(VendorInvitation::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(VendorOffer::class);
    }

    public function negotiations(): HasMany
    {
        return $this->hasMany(Negotiation::class);
    }

    public function selectionReports(): HasMany
    {
        return $this->hasMany(SelectionReport::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function progressClaims(): HasMany
    {
        return $this->hasMany(ProgressClaim::class);
    }

    public function handovers(): HasMany
    {
        return $this->hasMany(Handover::class);
    }
}
