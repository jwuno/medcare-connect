<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('relationship_to_client');
            $table->string('reference_number')->unique();
            $table->string('status')->default('submitted')->index();
            $table->timestamp('submitted_at')->nullable()->index();
            $table->foreignId('assigned_social_worker_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('assigned_at')->nullable();

            $table->string('occupation')->nullable();
            $table->decimal('income', 12, 2)->nullable();
            $table->text('medical_assistance_purpose');
            $table->string('house_type')->nullable();
            $table->string('house_ownership')->nullable();
            $table->string('cooking_method')->nullable();
            $table->string('comfort_room')->nullable();
            $table->decimal('electricity_expense', 12, 2)->nullable();
            $table->decimal('water_expense', 12, 2)->nullable();
            $table->decimal('house_rental_expense', 12, 2)->nullable();
            $table->decimal('education_expense', 12, 2)->nullable();
            $table->decimal('internet_expense', 12, 2)->nullable();
            $table->decimal('food_expense', 12, 2)->nullable();
            $table->decimal('clothing_expense', 12, 2)->nullable();
            $table->decimal('other_expense', 12, 2)->nullable();
            $table->text('other_expense_specify')->nullable();
            $table->json('special_classifications')->nullable();
            $table->boolean('attested')->default(false);
            $table->timestamp('attested_at')->nullable();

            $table->string('pgo_status')->nullable();
            $table->string('pgo_reference')->nullable();
            $table->timestamp('pgo_funded_at')->nullable();
            $table->text('pgo_remarks')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'submitted_at']);
            $table->index(['client_id', 'submitted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
