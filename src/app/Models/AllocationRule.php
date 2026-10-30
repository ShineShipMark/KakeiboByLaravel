<?php
namespace App\Models;

use App\Enum\AllocationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class AllocationRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
        'income_category_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /* =========================================================================
     * リレーション
     * ========================================================================= */

    public function incomeCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'income_category_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(AllocationRuleItem::class)->orderBy('priority');
    }

    /* =========================================================================
     * ドメインロジック
     * ========================================================================= */

    /**
     * 割合（%）指定の項目の合計が 100% を超えていないか検証する
     */
    public function validateTotalPercentage(): void
    {
        $totalPercentage = $this->items()
            ->where('type', AllocationType::Percentage)
            ->sum('percentage');

        if ($totalPercentage > 100.0) {
            throw new InvalidArgumentException('配分割合の合計が 100% を超えています。');
        }
    }
}