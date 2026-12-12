<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ArticleView extends Model
{
    /**
     * @var bool
     */
    public $timestamps = false;

    /**
     * @var string[]
     */
    protected $fillable = [
        'ip_address',
        'user_agent',
        'referer',
        'viewed_at',
    ];

    /**
     * @return string[]
     */
    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }

    public function scopeWithinLast30CalendarDays(Builder $query): Builder
    {
        return $query->where('viewed_at', '>=', Carbon::today(config('app.timezone'))->subDays(29));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function article(): BelongsTo
    {
        // Views of trashed articles are kept, so the log must still show which article they belong to.
        return $this->belongsTo(Article::class)->withTrashed();
    }
}
