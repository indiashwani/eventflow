<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'base_visitor_limit',
        'base_price',
        'increment_step',
        'addon_block_price',
        'max_extra_blocks',
        'max_team_members',
        'max_events',
        'validity_days',
        'is_trial',
        'is_featured',
        'is_active',
        'sort_order',
        'features',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'addon_block_price' => 'decimal:2',
            'is_trial' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'features' => 'array',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function calculateTotalVisitors(int $extraBlocks): int
    {
        $blocks = $this->is_trial ? 0 : max(0, min($extraBlocks, $this->max_extra_blocks));

        return $this->base_visitor_limit + ($blocks * $this->increment_step);
    }

    public function calculateTotalPrice(int $extraBlocks): float
    {
        $blocks = $this->is_trial ? 0 : max(0, min($extraBlocks, $this->max_extra_blocks));

        return round((float) $this->base_price + ($blocks * (float) $this->addon_block_price), 2);
    }
}
