<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('city')->nullable()->after('address');
            $table->string('contact_name')->nullable()->after('contact_email');
            $table->string('contact_title')->nullable()->after('contact_name');
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['city', 'contact_name', 'contact_title']);
        });
    }
};
