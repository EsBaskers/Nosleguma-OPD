<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'category', 'content', 'media_url', 'media_type', 'is_published'])]
class VolleyballPost extends Model
{
    /** @use HasFactory<\Database\Factories\VolleyballPostFactory> */
    use HasFactory;

    public const CATEGORIES = ['Jaunumi', 'Treniņi', 'Turnīri', 'Komandas', 'Padomi'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
