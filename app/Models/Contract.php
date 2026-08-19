<?php

namespace App\Models;

use App\Enums\ContractStatus;
use App\Enums\ContractType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'procurement_package_id',
        'selection_report_id',
        'vendor_id',
        'contract_number',
        'contract_type',
        'contract_date',
        'start_date',
        'end_date',
        'contract_amount',
        'contract_file',
        'term_count',
        'status',
        'signed_by',
    ];

    protected function casts(): array
    {
        return [
            'contract_type' => ContractType::class,
            'contract_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'contract_amount' => 'decimal:2',
            'term_count' => 'integer',
            'status' => ContractStatus::class,
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ProcurementPackage::class, 'procurement_package_id');
    }

    public function selectionReport(): BelongsTo
    {
        return $this->belongsTo(SelectionReport::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function signer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_by');
    }

    public function terms(): HasMany
    {
        return $this->hasMany(ContractTerm::class);
    }

    public function progressClaims(): HasMany
    {
        return $this->hasMany(ProgressClaim::class);
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(Disbursement::class);
    }

    public function handover(): HasOne
    {
        return $this->hasOne(Handover::class);
    }

    public function assetRegistrations(): HasMany
    {
        return $this->hasMany(AssetRegistration::class);
    }
}
