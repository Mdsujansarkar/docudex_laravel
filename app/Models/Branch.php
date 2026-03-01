<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'type',
        'ad_code',
    ];

    public function branchType(): BelongsTo
    {
        return $this->belongsTo(BranchType::class, 'type');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'branch_user');
    }

    public function mappedBranches(): BelongsToMany
    {
        return $this->belongsToMany(Branch::class, 'branch_map', 'branch_id', 'receiver_branch_id');
    }

    public function receiverBranches(): BelongsToMany
    {
        return $this->belongsToMany(Branch::class, 'branch_map', 'receiver_branch_id', 'branch_id');
    }
}
