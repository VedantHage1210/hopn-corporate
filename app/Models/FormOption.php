<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormOption extends Model
{
    public const GROUPS = [
        'service_need'  => 'Company service application: "What do you need?"',
        'collaboration' => 'Research collaboration: "How would you like to collaborate?"',
        'company_size'  => 'Project brief: "Company size" dropdown',
        'focus_area'    => 'Project brief: "Focus area" dropdown',
        'desired_start' => 'Project brief: "Desired start" dropdown',
        'budget_band'   => 'Project brief: "Budget band" dropdown (keep "I do not know yet" last)',
    ];

    protected $fillable = ['group', 'label_en', 'label_de', 'label_ar', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Checkbox options for a public form, in admin order. Empty collection when the table does not exist yet. */
    public static function forGroup(string $group)
    {
        try {
            return static::group($group)->active()->orderBy('sort_order')->orderBy('id')->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    public function label(string $lang = 'en'): string
    {
        return match ($lang) {
            'de'    => $this->label_de ?: $this->label_en,
            'ar'    => $this->label_ar ?: $this->label_en,
            default => $this->label_en,
        };
    }
}
