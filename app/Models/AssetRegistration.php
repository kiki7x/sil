<?php

namespace App\Models;

use App\Enums\AssetCondition;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'handover_id',
        'contract_id',
        'item_name',
        'nup_number',
        'quantity',
        'unit',
        'acquisition_value',
        'acquisition_date',
        'condition',
        'location',
        'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'acquisition_value' => 'decimal:2',
            'acquisition_date' => 'date',
            'condition' => AssetCondition::class,
        ];
    }

    public function handover(): BelongsTo
    {
        return $this->belongsTo(Handover::class);
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}
