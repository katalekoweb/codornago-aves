<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class SaasSetting extends Model
{
    public const CACHE_KEY = 'saas_settings.current';

    protected $fillable = [
        'site_name',
        'tagline',
        'logo_path',
        'favicon_path',
        'email',
        'support_email',
        'phone',
        'whatsapp',
        'whatsapp_default_message',
        'address',
        'city',
        'country',
        'business_hours',
        'instagram_url',
        'facebook_url',
        'linkedin_url',
        'youtube_url',
        'tiktok_url',
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'hero_cta_text',
        'hero_cta_url',
        'hero_image_path',
        'demo_video_url',
        'footer_about',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image_path',
        'google_analytics_id',
        'facebook_pixel_id',
        'maintenance_mode',
        'allow_registrations',
        'terms_url',
        'privacy_url',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_mode' => 'boolean',
            'allow_registrations' => 'boolean',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget(self::CACHE_KEY);
        });

        static::deleted(function (): void {
            Cache::forget(self::CACHE_KEY);
        });
    }

    public static function current(): self
    {
        $attributes = Cache::rememberForever(self::CACHE_KEY, function (): array {
            $setting = static::query()->first() ?? static::query()->create([
                'site_name' => config('app.name', 'SaaS Avícola'),
                'hero_cta_text' => 'Começar Agora',
                'allow_registrations' => true,
                'maintenance_mode' => false,
            ]);

            return $setting->getAttributes();
        });

        $instance = new static();
        $instance->setRawAttributes($attributes, true);
        $instance->exists = true;

        return $instance;
    }

    /**
     * Gera o link direto do WhatsApp limpo (ex.: https://wa.me/244923000000?text=...).
     */
    public function whatsappUrl(?string $customMessage = null): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        if ($digits === '') {
            return null;
        }

        $message = $customMessage ?? $this->whatsapp_default_message;
        $query = filled($message) ? ('?text=' . rawurlencode($message)) : '';

        return "https://wa.me/{$digits}{$query}";
    }
}
