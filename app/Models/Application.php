<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use HasFactory;

    public const STATUSES = [
        'submitted',
        'checking',
        'for_compliance',
        'rechecking',
        'verified',
        'approved_for_endorsement',
        'pgo_funding',
        'expired',
        'rejected',
        'withdrawn',
        'cancelled',
    ];

    protected $fillable = [
        'user_id', 'created_by_user_id', 'submission_channel', 'representative_name', 'representative_contact_number', 'representative_id_type', 'representative_first_name', 'representative_middle_name', 'representative_last_name', 'representative_suffix', 'representative_birthdate', 'representative_sex', 'representative_civil_status', 'representative_relationship', 'representative_address_house_street', 'representative_address_barangay', 'representative_address_municipality', 'representative_address_province', 'representative_address_zip', 'representative_identity_key', 'representative_user_id', 'assistance_received_at', 'assistance_confirmed_by', 'assistance_confirmation_reversed_at', 'assistance_confirmation_remarks', 'compliance_requested_at', 'expired_at', 'client_id', 'relationship_to_client', 'reference_number',
        'status', 'submitted_at', 'assigned_social_worker_id', 'assigned_at',
        'occupation', 'income', 'medical_assistance_purpose', 'house_type',
        'house_ownership', 'cooking_method', 'comfort_room',
        'electricity_expense', 'water_expense', 'house_rental_expense',
        'education_expense', 'internet_expense', 'food_expense',
        'clothing_expense', 'other_expense', 'other_expense_specify',
        'special_classifications', 'attested', 'attested_at', 'pgo_funded_at',
        'unresolved_case', 'unresolved_case_cleared_at', 'unresolved_case_cleared_by', 'unresolved_case_remarks',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'pgo_funded_at' => 'datetime',
            'assistance_received_at' => 'datetime',
            'assistance_confirmation_reversed_at' => 'datetime',
            'compliance_requested_at' => 'datetime',
            'expired_at' => 'datetime',
            'representative_birthdate' => 'date',
            'unresolved_case_cleared_at' => 'datetime',
            'unresolved_case' => 'boolean',
            'assigned_at' => 'datetime',
            'attested_at' => 'datetime',
            'attested' => 'boolean',
            'special_classifications' => 'array',
            'income' => 'decimal:2',
            'electricity_expense' => 'decimal:2',
            'water_expense' => 'decimal:2',
            'house_rental_expense' => 'decimal:2',
            'education_expense' => 'decimal:2',
            'internet_expense' => 'decimal:2',
            'food_expense' => 'decimal:2',
            'clothing_expense' => 'decimal:2',
            'other_expense' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function assignedSocialWorker(): BelongsTo { return $this->belongsTo(User::class, 'assigned_social_worker_id'); }
    public function documents(): HasMany { return $this->hasMany(ApplicationDocument::class); }
    public function familyMembers(): HasMany { return $this->hasMany(FamilyMember::class); }
    public function statusHistories(): HasMany { return $this->hasMany(ApplicationStatusHistory::class); }
    public function additionalDocumentRequests(): HasMany { return $this->hasMany(AdditionalDocumentRequest::class); }

    public function applicantStatus(): string
    {
        return match ($this->status) {
            'submitted' => 'Application Submitted',
            'checking', 'rechecking' => 'Under Review',
            'for_compliance' => 'Action Required',
            'verified' => 'Application Verified',
            'approved_for_endorsement' => 'Approved and Endorsed to PGO',
            'pgo_funding' => 'Awaiting for Assistance Release',
            'expired' => 'Application Expired',
            'rejected' => 'Application Rejected',
            'withdrawn' => 'Application Withdrawn',
            'cancelled' => 'Application Cancelled',
            default => 'Under Review',
        };
    }

    public function personnelStatus(): string
    {
        return match ($this->status) {
            'submitted' => 'Pending for Checking',
            'checking' => 'Checking Application',
            'for_compliance' => 'For Compliance',
            'rechecking' => 'Pending for Rechecking',
            'verified' => 'Verified',
            'approved_for_endorsement' => 'Approved for Endorsement to PGO',
            'pgo_funding' => 'Awaiting for Assistance Release',
            'expired' => 'Expired',
            'rejected' => 'Rejected',
            'withdrawn' => 'Withdrawn',
            'cancelled' => 'Cancelled',
            default => 'Under Review',
        };
    }

    public function nextReapplicationDate(): ?\Carbon\Carbon
    {
        // The waiting period starts only after the beneficiary/account holder confirms actual receipt.
        return $this->assistance_received_at?->copy()->addMonthsNoOverflow(3);
    }

    public function submittingUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
