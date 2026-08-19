<?php

namespace App\Models;

use App\Enums\DisbursementStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'progress_inspection_id',
        'contract_term_id',
        'contract_id',
        'sp2d_number',
        'amount',
        'disbursement_date',
        'spj_verified',
        'spj_verified_by',
        'spj_verified_at',
        'sp2d_file',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'disbursement_date' => 'date',
            'spj_verified' => 'boolean',
            'spj_verified_at' => 'datetime',
            'status' => DisbursementStatus::class,
        ];
    }

    public function progressInspection(): BelongsTo
    {
        return $this->belongsTo(ProgressInspection::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(ContractTerm::class, 'contract_term_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function spjVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'spj_verified_by');
    }
}
