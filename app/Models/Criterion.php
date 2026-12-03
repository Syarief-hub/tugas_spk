<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    use HasFactory;

    public const ATTRIBUTE_BENEFIT = 'benefit';

    public const ATTRIBUTE_COST = 'cost';

    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'name',
        'weight',
        'attribute',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'float',
        ];
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function isBenefit(): bool
    {
        return $this->attribute === self::ATTRIBUTE_BENEFIT;
    }
}
