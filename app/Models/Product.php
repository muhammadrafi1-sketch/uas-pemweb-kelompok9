<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id',
    'seller_id',
    'name',
    'slug',
    'description',
    'price',
    'condition_grade',
    'storage',
    'color',
    'battery_health',
    'image_path',
    'status',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_RESERVED = 'reserved';

    public const STATUS_SOLD = 'sold';

    public const STATUS_ARCHIVED = 'archived';

    public const CONDITIONS = [
        'like_new' => 'Seperti Baru',
        'good' => 'Baik',
        'fair' => 'Cukup',
    ];

    public const STATUSES = [
        self::STATUS_AVAILABLE => 'Tersedia',
        self::STATUS_RESERVED => 'Dipesan',
        self::STATUS_SOLD => 'Terjual',
        self::STATUS_ARCHIVED => 'Diarsipkan',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'battery_health' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function conditionLabel(): string
    {
        return self::CONDITIONS[$this->condition_grade] ?? $this->condition_grade;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
