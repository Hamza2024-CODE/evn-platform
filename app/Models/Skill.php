<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Skill extends Model
{
    use HasTranslations;

    protected $fillable = [
        'uuid',
        'code',
        'category_id',
        'name_ar',
        'name_fr',
        'name_en',
        'description_ar',
        'description_fr',
        'description_en',
        'icon',
        'image_path',
        'min_age',
        'max_age',
        'is_active',
        'show_on_home',
        'sort_order',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'show_on_home' => 'boolean',
        'min_age'      => 'integer',
        'max_age'      => 'integer',
        'sort_order'   => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($skill) {
            if (empty($skill->uuid)) {
                $skill->uuid = (string) Str::uuid();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(SkillCategory::class, 'category_id');
    }

    public function skillEquipments()
    {
        return $this->hasMany(SkillEquipment::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function getPdfUrl(): ?string
    {
        $num = null;
        if (!empty($this->code) && preg_match('/(\d+)/', (string) $this->code, $m)) {
            $num = (int) $m[1];
        } elseif (!empty($this->id)) {
            $num = (int) $this->id;
        }

        if ($num && $num >= 1 && $num <= 64) {
            $numStr = str_pad($num, 2, '0', STR_PAD_LEFT);
            $filename = "WSC2026_TD{$numStr}_en.pdf";
            if (file_exists(public_path('docs/td/' . $filename))) {
                return asset('docs/td/' . $filename);
            }
            return route('td.viewer', ['key' => 'td' . $numStr]);
        }

        if (file_exists(public_path('docs/GUIDE-PRATIQUE.pdf'))) {
            return asset('docs/GUIDE-PRATIQUE.pdf');
        }

        return null;
    }

    public function getSkillIcon(): string
    {
        $catId = (int) $this->category_id;
        return match($catId) {
            1 => 'cog',
            2 => 'cpu',
            3 => 'office-building',
            4 => 'truck',
            5 => 'sparkles',
            6 => 'user-group',
            default => 'cog',
        };
    }

    public function getSkillImageUrl(): string
    {
        if (!empty($this->image_path)) {
            if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                return $this->image_path;
            }
            return asset($this->image_path);
        }

        // Auto-match trade image by code or ID
        $num = null;
        if (!empty($this->code) && preg_match('/(\d+)/', (string) $this->code, $m)) {
            $num = str_pad((int) $m[1], 2, '0', STR_PAD_LEFT);
        } elseif (!empty($this->id)) {
            $num = str_pad((int) $this->id, 2, '0', STR_PAD_LEFT);
        }

        if ($num && file_exists(public_path("images/skills/trade_{$num}.png"))) {
            return asset("images/skills/trade_{$num}.png");
        }

        $catId = (int) $this->category_id;
        $catFallback = match($catId) {
            1 => 'ict.png',
            2 => 'manufacturing.png',
            3 => 'construction.png',
            4 => 'transport.png',
            5 => 'creative.png',
            6 => 'services.png',
            default => 'manufacturing.png',
        };

        if (file_exists(public_path("images/skills/{$catFallback}"))) {
            return asset("images/skills/{$catFallback}");
        }

        return asset('images/skills/manufacturing.png');
    }

    public function assessmentModules()
    {
        return $this->hasMany(CompetitionAssessmentModule::class);
    }
}
