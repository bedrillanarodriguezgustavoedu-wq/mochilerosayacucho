<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'logo_path',
        'logo_url',
        'admin_logo_path',
        'admin_logo_url',
        'contact_email',
        'contact_phone',
        'contact_address',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'youtube_url',
        'whatsapp_url',
        'seo_title',
        'seo_description',
        'footer_text',
        'primary_color',
        'accent_color',
        'show_hero_text',
        'show_hero_card',
    ];

    protected $attributes = [
        'site_name' => 'Andeana',
        'tagline' => 'Viajes que dejan huella.',
        'primary_color' => '#35142b',
        'accent_color' => '#e00078',
        'show_hero_text' => true,
        'show_hero_card' => true,
    ];

    protected function casts(): array
    {
        return [
            'show_hero_text' => 'boolean',
            'show_hero_card' => 'boolean',
        ];
    }

    public function resolvedLogoUrl(): ?string
    {
        if ($this->logo_path !== null) {
            return Storage::disk('public')->url($this->logo_path);
        }

        return $this->logo_url;
    }

    public function resolvedAdminLogoUrl(): ?string
    {
        if ($this->admin_logo_path !== null) {
            return Storage::disk('public')->url($this->admin_logo_path);
        }

        return $this->admin_logo_url ?: $this->resolvedLogoUrl();
    }
}
