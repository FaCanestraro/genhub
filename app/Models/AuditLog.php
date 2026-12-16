<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use MassPrunable;

    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subDays(config('logging.audit_retention_days')));
    }

    protected $fillable = [
        'company_id', 'causer_id', 'area', 'action', 'status', 'description',
        'input', 'output', 'ai_model', 'duration_ms',
        'subject_type', 'subject_id', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'input' => 'array',
        'output' => 'array',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function causer()
    {
        return $this->belongsTo(User::class, 'causer_id');
    }

    public function subject()
    {
        return $this->morphTo();
    }
}
