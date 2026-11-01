<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    use HasFactory;

    protected $table = 'application_family_members';

    protected $fillable = [
        'application_id', 'name', 'age', 'sex', 'civil_status',
        'relationship_to_client', 'educational_attainment', 'occupation_income', 'remarks',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
