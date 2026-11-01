<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'document_type', 'original_name', 'file_path',
        'status', 'remarks', 'checked_by', 'checked_at', 'submitted_at',
        'replaces_document_id', 'compliance_requested_at', 'compliance_submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
            'submitted_at' => 'datetime',
            'compliance_requested_at' => 'datetime',
            'compliance_submitted_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function replacedDocument(): BelongsTo
    {
        return $this->belongsTo(self::class, 'replaces_document_id');
    }

    public function replacements()
    {
        return $this->hasMany(self::class, 'replaces_document_id');
    }

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
