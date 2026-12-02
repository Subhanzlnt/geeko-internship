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
        if (Schema::hasColumn('logbooks', 'status')) {
            Schema::table('logbooks', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('logbooks', 'status')) {
            Schema::table('logbooks', function (Blueprint $table) {
                $table->enum('status', ['submitted', 'approved', 'rejected'])->default('approved')->after('signature_mentor');
            });
        }
    }
};
