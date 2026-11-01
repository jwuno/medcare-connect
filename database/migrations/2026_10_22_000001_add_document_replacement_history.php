<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('application_documents', function (Blueprint $table) {
            $table->foreignId('replaces_document_id')->nullable()->after('application_id')->constrained('application_documents')->nullOnDelete();
            $table->timestamp('compliance_requested_at')->nullable()->after('submitted_at');
            $table->timestamp('compliance_submitted_at')->nullable()->after('compliance_requested_at');
        });
    }

    public function down(): void
    {
        Schema::table('application_documents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('replaces_document_id');
            $table->dropColumn(['compliance_requested_at', 'compliance_submitted_at']);
        });
    }
};
