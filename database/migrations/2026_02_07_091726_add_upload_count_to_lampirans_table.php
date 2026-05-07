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
        Schema::table('lampirans', function (Blueprint $table) {
            $table->unsignedInteger('upload_count')->default(1)->after('keterangan');
            $table->timestamp('last_uploaded_at')->nullable()->after('upload_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lampirans', function (Blueprint $table) {
            $table->dropColumn(['upload_count', 'last_uploaded_at']);
        });
    }
};
