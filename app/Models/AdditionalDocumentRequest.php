<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdditionalDocumentRequest extends Model
{
    protected $fillable = ['application_id', 'requested_by', 'document_name', 'reason', 'status', 'fulfilled_by_document_id', 'requested_at', 'submitted_at', 'fulfilled_at'];

    protected function casts(): array
    {
        return ['requested_at' => 'datetime', 'submitted_at' => 'datetime', 'fulfilled_at' => 'datetime'];
    }

    public function application(): BelongsTo { return $this->belongsTo(Application::class); }
    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requested_by'); }
    public function fulfilledDocument(): BelongsTo { return $this->belongsTo(ApplicationDocument::class, 'fulfilled_by_document_id'); }
}
