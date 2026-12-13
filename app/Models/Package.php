<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Package extends Model
{
    protected $fillable = [
        'destination_id',
        'name',
        'slug',
        'summary',
        'description',
        'duration_days',
        'price',
        'max_travelers',
        'featured_image',
        'image_path',
        'whatsapp_phone',
        'whatsapp_message',
        'is_featured',
        'is_published',
    ];

    public function resolvedFeaturedImageUrl(): ?string
    {
        if ($this->image_path !== null) {
            return Storage::disk('public')->url($this->image_path);
        }

        return $this->featured_image;
    }

    public function whatsappReservationUrl(?string $fallbackUrl = null): ?string
    {
        $phone = preg_replace('/\D+/', '', $this->whatsapp_phone ?? '');
        $baseUrl = $phone !== '' ? 'https://wa.me/'.$phone : $fallbackUrl;

        if ($baseUrl === null || $baseUrl === '') {
            return null;
        }

        $parts = parse_url($baseUrl);

        if ($parts === false || ! isset($parts['scheme'], $parts['host'])) {
            return null;
        }

        parse_str($parts['query'] ?? '', $query);
        $query['text'] = $this->whatsapp_message !== null && trim($this->whatsapp_message) !== ''
            ? str_replace('{viaje}', $this->name, trim($this->whatsapp_message))
            : 'Quiero hacer una reserva de viaje: '.$this->name.'.';

        $url = $parts['scheme'].'://'.$parts['host'];
        if (isset($parts['port'])) {
            $url .= ':'.$parts['port'];
        }
        $url .= $parts['path'] ?? '';
        $url .= '?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986);

        if (isset($parts['fragment'])) {
            $url .= '#'.$parts['fragment'];
        }

        return $url;
    }

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'price' => 'decimal:2',
            'max_travelers' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
