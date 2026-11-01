<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('client_code')->unique();
            $table->string('full_name');
            $table->string('contact_number')->nullable();
            $table->text('address')->nullable();
            $table->date('birthdate');
            $table->string('sex');
            $table->string('civil_status');
            $table->string('religion')->nullable();
            $table->string('birthplace')->nullable();
            $table->string('educational_attainment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
