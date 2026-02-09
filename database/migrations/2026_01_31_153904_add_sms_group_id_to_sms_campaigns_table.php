<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sms_campaigns', function (Blueprint $table) {
            $table->foreignId('sms_group_id')->nullable()->after('target_audience')->constrained('sms_groups')->onDelete('set null');
        });

        // SQLite için enum değişikliği yapılamaz, bu yüzden sadece sütun ekliyoruz
        // Enum değişikliği için ayrı bir migration gerekebilir veya veritabanı tipine göre
        // MySQL/MariaDB için:
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE sms_campaigns MODIFY COLUMN target_audience ENUM('all_students', 'all_admins', 'custom_list', 'custom_group') DEFAULT 'all_students'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sms_campaigns', function (Blueprint $table) {
            $table->dropForeign(['sms_group_id']);
            $table->dropColumn('sms_group_id');
        });

        // Enum'ı eski haline döndür
        DB::statement("ALTER TABLE sms_campaigns MODIFY COLUMN target_audience ENUM('all_students', 'all_admins', 'custom_list') DEFAULT 'all_students'");
    }
};
