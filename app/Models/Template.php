<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Template extends Model
{
    protected $fillable = [
        'user_id', 'title', 'prompt', 'type', 'preview_path',
    ];

    // is_favorite não é coluna: vem do withExists por empresa no TemplateController.
    protected $casts = [
        'is_favorite' => 'boolean',
    ];

    protected $appends = ['preview_url'];

    public function getPreviewUrlAttribute(): ?string
    {
        if (!$this->preview_path) return null;
        return str_starts_with($this->preview_path, 'http')
            ? $this->preview_path
            : Storage::disk('r2')->url($this->preview_path);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(Company::class, 'template_favorites')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
