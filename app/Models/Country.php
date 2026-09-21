<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Country extends Model
{
    use HasTranslations;

    protected $fillable = [
        'uuid',
        'iso2',
        'iso3',
        'code',
        'name_ar',
        'name_fr',
        'name_en',
        'nationality_ar',
        'nationality_fr',
        'nationality_en',
        'phone_code',
        'flag',
        'flag_emoji',
        'is_african',
        'is_algeria',
        'requires_passport',
        'requires_national_id',
        'is_active',
    ];

    protected $casts = [
        'is_african' => 'boolean',
        'is_algeria' => 'boolean',
        'requires_passport' => 'boolean',
        'requires_national_id' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($country) {
            if (empty($country->uuid)) {
                $country->uuid = (string) Str::uuid();
            }

            if (empty($country->iso2)) {
                if (!empty($country->code)) {
                    $c = strtoupper(trim($country->code));
                    $country->iso2 = strlen($c) >= 2 ? substr($c, 0, 2) : $c;
                } else {
                    $name = strtoupper(trim($country->name_en ?? $country->name_fr ?? 'XX'));
                    $country->iso2 = substr(preg_replace('/[^A-Z]/', '', $name) ?: 'XX', 0, 2);
                }
            }

            if (empty($country->iso3)) {
                $iso2 = $country->iso2 ?? 'XX';
                $country->iso3 = strlen($iso2) === 2 ? $iso2 . 'A' : 'XXX';
            }
        });

        static::updating(function ($country) {
            if (empty($country->iso2) && !empty($country->code)) {
                $c = strtoupper(trim($country->code));
                $country->iso2 = strlen($c) >= 2 ? substr($c, 0, 2) : $c;
            }
            if (empty($country->iso3) && !empty($country->iso2)) {
                $country->iso3 = strlen($country->iso2) === 2 ? $country->iso2 . 'A' : 'XXX';
            }
        });
    }

    public function getCodeAttribute(): string
    {
        return $this->iso2 ?: ($this->iso3 ?: '');
    }

    public function setCodeAttribute($value)
    {
        $c = strtoupper(trim($value ?? ''));
        if (!empty($c)) {
            $this->attributes['iso2'] = strlen($c) >= 2 ? substr($c, 0, 2) : $c;
            $this->attributes['iso3'] = strlen($c) === 3 ? $c : (strlen($c) === 2 ? $c . 'A' : 'XXX');
        }
    }

    public function setFlagEmojiAttribute($value)
    {
        $this->attributes['flag'] = $value;
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function delegations()
    {
        return $this->hasMany(CountryDelegation::class);
    }

    public function editionCountries()
    {
        return $this->hasMany(EditionCountry::class);
    }
}
