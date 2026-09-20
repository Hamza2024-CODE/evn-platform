<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Partner extends Model
{
    protected $appends = ['logo_url'];

    public function getLogoUrlAttribute(): string
    {
        if (empty($this->logo_path)) {
            return asset('africa-logo-trimmed.png');
        }
        if (str_starts_with($this->logo_path, 'http://') || str_starts_with($this->logo_path, 'https://')) {
            return $this->logo_path;
        }
        return asset(ltrim($this->logo_path, '/'));
    }

    use HasTranslations;

    protected $fillable = [
        'uuid',
        'name_ar',
        'name_fr',
        'name_en',
        'logo_path',
        'website_url',
        'description_ar',
        'description_fr',
        'description_en',
        'partner_type',
        'level',
        'sort_order',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($partner) {
            if (empty($partner->uuid)) {
                $partner->uuid = (string) Str::uuid();
            }
        });
    }
}
