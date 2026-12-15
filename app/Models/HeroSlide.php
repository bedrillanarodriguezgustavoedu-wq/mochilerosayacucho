<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSlide extends Model
{
    protected $fillable = [
        'eyebrow',
        'title',
        'subtitle',
        'button_text',
        'button_url',
        'image_url',
        'image_path',
        'sort_order',
        'is_published',
        'show_overlay_text',
        'show_featured_card',
    ];

    public function resolvedImageUrl(): ?string
    {
        if ($this->image_path !== null) {
            return Storage::disk('public')->url($this->image_path);
        }

        return $this->image_url;
    }

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
            'show_overlay_text' => 'boolean',
            'show_featured_card' => 'boolean',
        ];
    }
}
