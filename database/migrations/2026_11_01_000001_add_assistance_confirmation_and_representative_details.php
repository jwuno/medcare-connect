<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            foreach (['address_house_street', 'address_barangay', 'address_municipality', 'address_province', 'address_zip'] as $column) {
                if (! Schema::hasColumn('clients', $column)) $table->string($column)->nullable();
            }
        });
        Schema::table('applications', function (Blueprint $table) {
            $columns = [
                'representative_first_name' => fn ($t) => $t->string('representative_first_name')->nullable(),
                'representative_middle_name' => fn ($t) => $t->string('representative_middle_name')->nullable(),
                'representative_last_name' => fn ($t) => $t->string('representative_last_name')->nullable(),
                'representative_suffix' => fn ($t) => $t->string('representative_suffix', 30)->nullable(),
                'representative_birthdate' => fn ($t) => $t->date('representative_birthdate')->nullable(),
                'representative_sex' => fn ($t) => $t->string('representative_sex', 20)->nullable(),
                'representative_civil_status' => fn ($t) => $t->string('representative_civil_status', 100)->nullable(),
                'representative_relationship' => fn ($t) => $t->string('representative_relationship', 100)->nullable(),
                'representative_address_house_street' => fn ($t) => $t->string('representative_address_house_street')->nullable(),
                'representative_address_barangay' => fn ($t) => $t->string('representative_address_barangay')->nullable(),
                'representative_address_municipality' => fn ($t) => $t->string('representative_address_municipality')->nullable(),
                'representative_address_province' => fn ($t) => $t->string('representative_address_province')->nullable(),
                'representative_address_zip' => fn ($t) => $t->string('representative_address_zip', 10)->nullable(),
                'representative_identity_key' => fn ($t) => $t->string('representative_identity_key', 64)->nullable()->index(),
                'representative_user_id' => fn ($t) => $t->foreignId('representative_user_id')->nullable()->constrained('users')->nullOnDelete(),
                'assistance_received_at' => fn ($t) => $t->timestamp('assistance_received_at')->nullable()->index(),
                'assistance_confirmed_by' => fn ($t) => $t->foreignId('assistance_confirmed_by')->nullable()->constrained('users')->nullOnDelete(),
                'assistance_confirmation_reversed_at' => fn ($t) => $t->timestamp('assistance_confirmation_reversed_at')->nullable(),
                'assistance_confirmation_remarks' => fn ($t) => $t->text('assistance_confirmation_remarks')->nullable(),
                'compliance_requested_at' => fn ($t) => $t->timestamp('compliance_requested_at')->nullable()->index(),
                'expired_at' => fn ($t) => $t->timestamp('expired_at')->nullable()->index(),
            ];
            foreach ($columns as $column => $add) if (! Schema::hasColumn('applications', $column)) $add($table);
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (Schema::hasColumn('applications', 'assistance_confirmed_by')) $table->dropConstrainedForeignId('assistance_confirmed_by');
            if (Schema::hasColumn('applications', 'representative_user_id')) $table->dropConstrainedForeignId('representative_user_id');
            $drop = ['representative_first_name','representative_middle_name','representative_last_name','representative_suffix','representative_birthdate','representative_sex','representative_civil_status','representative_relationship','representative_address_house_street','representative_address_barangay','representative_address_municipality','representative_address_province','representative_address_zip','representative_identity_key','assistance_received_at','assistance_confirmation_reversed_at','assistance_confirmation_remarks','compliance_requested_at','expired_at'];
            foreach ($drop as $column) if (Schema::hasColumn('applications', $column)) $table->dropColumn($column);
        });
        Schema::table('clients', function (Blueprint $table) {
            $drop = ['address_house_street','address_barangay','address_municipality','address_province','address_zip'];
            foreach ($drop as $column) if (Schema::hasColumn('clients', $column)) $table->dropColumn($column);
        });
    }
};
