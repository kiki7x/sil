<?php

namespace App\Models;

use App\Enums\TermStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ContractTerm extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'term_number',
        'term_name',
        'percentage',
        'amount',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'term_number' => 'integer',
            'percentage' => 'decimal:2',
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'status' => TermStatus::class,
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function progressClaims(): HasMany
    {
        return $this->hasMany(ProgressClaim::class);
    }

    public function progressInspection(): HasOne
    {
        return $this->hasOne(ProgressInspection::class);
    }

    public function disbursement(): HasOne
    {
        return $this->hasOne(Disbursement::class);
    }
}
