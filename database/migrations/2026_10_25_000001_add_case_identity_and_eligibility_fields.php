<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Existing cases already in PGO Funding predate the timestamp fix. Use the
        // best available historical timestamp so the eligibility rule remains usable.
        if (Schema::hasColumn('applications', 'pgo_funded_at')) {
            DB::table('applications')->where('status', 'pgo_funding')->whereNull('pgo_funded_at')->update(['pgo_funded_at' => DB::raw('COALESCE(updated_at, submitted_at)')]);
        }
        Schema::table('clients', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('full_name');
            $table->string('middle_name')->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('middle_name');
            $table->string('suffix', 30)->nullable()->after('last_name');
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->foreignId('created_by_user_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->string('submission_channel', 20)->default('portal')->after('created_by_user_id');
            $table->string('representative_name')->nullable()->after('relationship_to_client');
            $table->string('representative_contact_number', 50)->nullable()->after('representative_name');
            $table->string('representative_id_type')->nullable()->after('representative_contact_number');
            $table->boolean('unresolved_case')->default(false)->index();
            $table->timestamp('unresolved_case_cleared_at')->nullable();
            $table->foreignId('unresolved_case_cleared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('unresolved_case_remarks')->nullable();
        });

        DB::table('applications')->whereNull('created_by_user_id')->update(['created_by_user_id' => DB::raw('user_id')]);

        Schema::create('additional_document_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('document_name');
            $table->text('reason');
            $table->string('status')->default('requested')->index();
            $table->foreignId('fulfilled_by_document_id')->nullable()->constrained('application_documents')->nullOnDelete();
            $table->timestamp('requested_at');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('additional_document_requests');
        Schema::table('applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by_user_id');
            $table->dropConstrainedForeignId('unresolved_case_cleared_by');
            $table->dropColumn(['submission_channel', 'representative_name', 'representative_contact_number', 'representative_id_type', 'unresolved_case', 'unresolved_case_cleared_at', 'unresolved_case_remarks']);
        });
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'middle_name', 'last_name', 'suffix']);
        });
    }
};
