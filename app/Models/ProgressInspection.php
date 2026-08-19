<?php

namespace App\Models;

use App\Enums\InspectionResult;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProgressInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'progress_claim_id',
        'contract_term_id',
        'bapk_number',
        'inspection_date',
        'result',
        'note',
        'bapk_file',
        'inspected_by',
    ];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
            'result' => InspectionResult::class,
        ];
    }

    public function claim(): BelongsTo
    {
        return $this->belongsTo(ProgressClaim::class, 'progress_claim_id');
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(ContractTerm::class, 'contract_term_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }

    public function disbursement(): HasOne
    {
        return $this->hasOne(Disbursement::class);
    }
}
