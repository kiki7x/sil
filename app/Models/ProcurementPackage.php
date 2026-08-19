<?php

namespace App\Models;

use App\Enums\PackageStatus;
use App\Enums\ProcurementMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'procurement_proposal_id',
        'package_number',
        'name',
        'budget_ceiling',
        'mak_code',
        'hps_amount',
        'hps_file',
        'procurement_method',
        'status',
        'published_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => PackageStatus::class,
            'procurement_method' => ProcurementMethod::class,
            'budget_ceiling' => 'decimal:2',
            'hps_amount' => 'decimal:2',
            'published_at' => 'datetime',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(ProcurementProposal::class, 'procurement_proposal_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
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

    public function selectionReport(): HasOne
    {
        return $this->hasOne(SelectionReport::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }
}
