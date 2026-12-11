<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Optional: limit a student campaign to one driving school (null = all schools).
        Schema::table('sms_campaigns', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('sms_group_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sms_campaigns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_id');
        });
    }
};
