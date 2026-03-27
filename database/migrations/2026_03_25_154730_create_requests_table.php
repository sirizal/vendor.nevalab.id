<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_no')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('buyer_specialist_id')->nullable()->constrained('buyer_specialists')->nullOnDelete();

            // User Info
            $table->string('user_name');
            $table->string('user_position');
            $table->string('user_area');
            $table->string('user_phone');
            $table->string('user_email');

            // Project Info
            $table->string('project_name');
            $table->text('project_scope');
            $table->string('project_location');
            $table->enum('request_type', ['Sourcing Supplier', 'Penawaran Harga']);
            $table->decimal('budget', 15, 2);
            $table->boolean('has_competitor')->default(false);
            $table->text('competitor_details')->nullable();

            // Reference Vendor (for budget < 110M)
            $table->boolean('has_reference_vendor')->default(false);
            $table->string('reference_vendor_name')->nullable();
            $table->string('reference_vendor_pic')->nullable();
            $table->string('reference_vendor_phone')->nullable();
            $table->string('reference_vendor_email')->nullable();

            // Quotation
            $table->integer('quotation_count')->default(1);

            // Coverage Area
            $table->decimal('coverage_area', 10, 2)->nullable();

            // High Risk Work (JSON array)
            $table->json('high_risk_works')->nullable();

            // Special License
            $table->text('special_license')->nullable();

            // Timeframe
            $table->string('timeframe')->nullable();

            // Attachment
            $table->string('attachment_path')->nullable();

            // Status
            $table->enum('status', ['New', 'In Progress', 'Completed', 'Rejected'])->default('New');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
