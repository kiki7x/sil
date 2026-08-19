<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Handover extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'vendor_id',
        'bast_number',
        'handover_date',
        'note',
        'bast_file',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'handover_date' => 'date',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function assetRegistrations(): HasMany
    {
        return $this->hasMany(AssetRegistration::class);
    }
}
