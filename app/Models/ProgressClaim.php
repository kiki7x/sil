<?php

namespace App\Models;

use App\Enums\ClaimStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProgressClaim extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_term_id',
        'contract_id',
        'vendor_id',
        'claim_date',
        'progress_percentage',
        'description',
        'evidence_files',
        'invoice_file',
        'tax_invoice_file',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'claim_date' => 'date',
            'progress_percentage' => 'decimal:2',
            'evidence_files' => 'array',
            'status' => ClaimStatus::class,
        ];
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(ContractTerm::class, 'contract_term_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function progressInspection(): HasOne
    {
        return $this->hasOne(ProgressInspection::class);
    }
}
