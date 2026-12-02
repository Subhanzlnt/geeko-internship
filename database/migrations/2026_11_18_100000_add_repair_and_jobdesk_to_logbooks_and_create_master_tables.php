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
        // 1. Master Job Categories (Jenis Job Desk)
        Schema::create('job_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->nullable();
            $table->timestamps();
        });

        // 2. Master Jobdesks (Turunan Job Desk)
        Schema::create('jobdesks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_category_id')->constrained('job_categories')->cascadeOnDelete();
            $table->string('name');
            $table->integer('points')->default(0);
            $table->timestamps();
        });

        // 3. Master Customer Service
        Schema::create('customer_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('branch_id', 20)->nullable();
            $table->string('phone', 30)->nullable();
            $table->timestamps();
        });

        // 4. Master Teknisi
        Schema::create('technicians', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('division', 100)->nullable();
            $table->string('branch_id', 20)->nullable();
            $table->string('phone', 30)->nullable();
            $table->timestamps();
        });

        // 5. Add columns to logbooks table
        Schema::table('logbooks', function (Blueprint $table) {
            $table->string('repair_code', 100)->nullable()->after('work_type');
            $table->string('cs_name', 150)->nullable()->after('customer_name');
            $table->string('job_category', 150)->nullable()->after('work_type');
            $table->string('job_detail', 255)->nullable()->after('job_category');
            $table->integer('job_point')->default(0)->after('job_detail');
            $table->text('damage_description')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            $table->dropColumn([
                'repair_code',
                'cs_name',
                'job_category',
                'job_detail',
                'job_point',
                'damage_description',
            ]);
        });

        Schema::dropIfExists('technicians');
        Schema::dropIfExists('customer_services');
        Schema::dropIfExists('jobdesks');
        Schema::dropIfExists('job_categories');
    }
};
