<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Template extends Model
{
    protected $fillable = [
        'user_id',
        'template_group_id',
        'name',
        'content',
        'variables',
        'usage_count',
        'is_active',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function templateGroup(): BelongsTo
    {
        return $this->belongsTo(TemplateGroup::class);
    }

    public function campaigns(): BelongsToMany
    {
        return $this->belongsToMany(Campaign::class, 'campaign_template')
            ->withTimestamps();
    }

    public function replaceVariables(array $data): string
    {
        $content = $this->content;
        
        // Support both {variable} and @variable formats
        $replacements = [
            '{name}' => $data['name'] ?? ($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''),
            '{first_name}' => $data['first_name'] ?? $data['firstname'] ?? '',
            '{firstname}' => $data['first_name'] ?? $data['firstname'] ?? '',
            '@firstname' => $data['first_name'] ?? $data['firstname'] ?? '',
            '{last_name}' => $data['last_name'] ?? $data['lastname'] ?? '',
            '{lastname}' => $data['last_name'] ?? $data['lastname'] ?? '',
            '@lastname' => $data['last_name'] ?? $data['lastname'] ?? '',
            '{phone}' => $data['phone'] ?? $data['phone_number'] ?? '',
            '{phone_number}' => $data['phone'] ?? $data['phone_number'] ?? '',
            '{email}' => $data['email'] ?? '',
            '{company}' => $data['company'] ?? '',
            '{address}' => $data['address'] ?? '',
            '@address' => $data['address'] ?? '',
            '{city}' => $data['city'] ?? '',
            '@city' => $data['city'] ?? '',
            '{state}' => $data['state'] ?? '',
            '@state' => $data['state'] ?? '',
        ];

        foreach ($replacements as $key => $value) {
            $content = str_replace($key, $value, $content);
        }

        return $content;
    }

    public function getCharacterCountAttribute(): int
    {
        return mb_strlen($this->content);
    }
}
