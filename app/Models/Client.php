<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_code',
        'full_name',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'contact_number',
        'address',
        'address_house_street', 'address_barangay', 'address_municipality', 'address_province', 'address_zip',
        'birthdate',
        'sex',
        'civil_status',
        'religion',
        'birthplace',
        'educational_attainment',
    ];

    protected function casts(): array
    {
        return ['birthdate' => 'date'];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function getAgeAttribute(): int
    {
        return $this->birthdate->age;
    }
}
