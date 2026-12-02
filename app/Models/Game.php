<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'developer',
        'description',
        'image',
        'game_link',
        'platform',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
