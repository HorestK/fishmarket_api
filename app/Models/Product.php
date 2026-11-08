<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    public function category(): BelongsTo{
        return $this->belongsTo(Category::class);
    }

    public function likers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'likes',
            'product_id',
            'user_id')->withTimestamps();
    }

    public function scopeInDiscounts(Builder $query){
        $now = now();
        return $query->whereNotNull('sale_price')
            ->where(function (Builder $query) use ($now){
                $query->whereNull('sale_start_date')
                    ->orWhereDate('sale_start_date', '<=', $now);
            })
            ->where(function (Builder $query) use ($now){
                $query->whereNull('sale_end_date')
                    ->orWhereDate('sale_end_date', '>=', $now);
            });
    }
}
