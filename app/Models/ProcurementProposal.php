<?php

namespace App\Models;

use App\Enums\ProposalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementProposal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'proposal_number',
        'title',
        'description',
        'work_unit_id',
        'proposed_by',
        'estimated_budget',
        'nota_dinas_file',
        'status',
        'asset_review_note',
        'asset_reviewed_by',
        'asset_reviewed_at',
        'kpa_approval_note',
        'kpa_approval_file',
        'kpa_approved_by',
        'kpa_approved_at',
        'ppk_disposition_note',
        'ppk_disposition_file',
        'ppk_reviewed_by',
        'ppk_reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ProposalStatus::class,
            'estimated_budget' => 'decimal:2',
            'asset_reviewed_at' => 'datetime',
            'kpa_approved_at' => 'datetime',
            'ppk_reviewed_at' => 'datetime',
        ];
    }

    public function workUnit(): BelongsTo
    {
        return $this->belongsTo(WorkUnit::class);
    }

    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function assetReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asset_reviewed_by');
    }

    public function kpaApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kpa_approved_by');
    }

    public function ppkReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ppk_reviewed_by');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ProcurementPackage::class);
    }
}
