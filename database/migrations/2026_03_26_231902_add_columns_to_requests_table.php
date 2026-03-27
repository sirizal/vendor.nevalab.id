<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            // User Info
            $table->string('user_key_account')->nullable();

            // Coverage Area
            $table->decimal('volume', 15, 2)->nullable();
            $table->decimal('decimal', 15, 2)->nullable();

            // Survey
            $table->boolean('has_boq')->default(false);
            $table->string('boq_file')->nullable();
            $table->string('survey_address')->nullable();
            $table->string('survey_contact_name')->nullable();
            $table->string('survey_contact_phone')->nullable();
            $table->date('survey_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('project_city')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            //
        });
    }
};
