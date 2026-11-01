<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('role');
            $table->boolean('must_change_password')->default(false)->after('is_active');
            $table->index(['role', 'is_active']);
        });
        Schema::table('applications', function (Blueprint $table) {
            $table->index(['status', 'submitted_at']);
            $table->index(['assigned_social_worker_id', 'status']);
        });
        Schema::table('application_status_histories', function (Blueprint $table) {
            $table->index(['user_id', 'action', 'created_at'], 'ash_user_action_created_idx');
            $table->index(['to_status', 'created_at'], 'ash_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('application_status_histories', function (Blueprint $table) {
            $table->dropIndex('ash_user_action_created_idx');
            $table->dropIndex('ash_status_created_idx');
        });
        Schema::table('applications', function (Blueprint $table) {
            $table->dropIndex(['status', 'submitted_at']);
            $table->dropIndex(['assigned_social_worker_id', 'status']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'is_active']);
            $table->dropColumn(['is_active', 'must_change_password']);
        });
    }
};
