<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'year', 'plot', 'img', 'user_id',
    ];

    /**
     * Relazione One-to-Many (lato "Many"): un libro appartiene a un solo utente.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
