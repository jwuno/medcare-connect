<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseAssignment extends Model
{
    protected $fillable = ['application_id', 'from_user_id', 'to_user_id', 'action_by', 'action', 'reason'];
    public function application(): BelongsTo { return $this->belongsTo(Application::class); }
    public function fromUser(): BelongsTo { return $this->belongsTo(User::class, 'from_user_id'); }
    public function toUser(): BelongsTo { return $this->belongsTo(User::class, 'to_user_id'); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'action_by'); }
}
