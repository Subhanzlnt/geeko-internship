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
        // Update users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->enum('role', ['admin', 'mentor', 'intern'])->default('intern')->after('phone');
            $table->string('avatar')->nullable()->after('role');
        });

        // 1. Schools Table
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->timestamps();
        });

        // 2. Buildings (Office Locations for Geolocation Check)
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->unsignedInteger('radius_meters')->default(100);
            $table->timestamps();
        });

        // 3. Shifts (Working Hours)
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->time('time_in');
            $table->time('time_out');
            $table->timestamps();
        });

        // 4. Intern Profiles
        Schema::create('intern_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('intern_code', 30)->unique();
            $table->foreignId('school_id')->nullable()->constrained('schools')->nullOnDelete();
            $table->string('class_name', 50)->nullable();
            $table->string('birth_place', 60)->nullable();
            $table->date('birth_date')->nullable();
            $table->foreignId('building_id')->nullable()->constrained('buildings')->nullOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained('shifts')->nullOnDelete();
            $table->enum('status', ['active', 'alumni', 'inactive'])->default('active');
            $table->timestamps();
        });

        // 5. Presences (Selfie & Geolocation Attendance)
        Schema::create('presences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('presence_date')->index();
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();
            $table->string('picture_in')->nullable();
            $table->string('picture_out')->nullable();
            $table->decimal('latitude_in', 10, 8)->nullable();
            $table->decimal('longitude_in', 11, 8)->nullable();
            $table->decimal('latitude_out', 10, 8)->nullable();
            $table->decimal('longitude_out', 11, 8)->nullable();
            $table->enum('status', ['ontime', 'late', 'very_late', 'permit', 'sick', 'holiday'])->default('ontime');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'presence_date']);
        });

        // 6. Logbooks (Daily Activity Reports)
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('log_date')->index();
            $table->string('work_type', 100);
            $table->string('customer_name')->nullable();
            $table->string('technician_name')->nullable();
            $table->text('description');
            $table->string('photo')->nullable();
            $table->string('signature_intern')->nullable();
            $table->string('signature_mentor')->nullable();
            $table->enum('status', ['submitted', 'approved', 'rejected'])->default('submitted');
            $table->text('mentor_feedback')->nullable();
            $table->timestamps();
        });

        // 7. Recruitments (Internship Application)
        Schema::create('recruitments', function (Blueprint $table) {
            $table->id();
            $table->string('leader_name');
            $table->string('leader_email');
            $table->string('leader_phone', 20);
            $table->text('leader_address')->nullable();
            $table->string('school_name');
            $table->text('school_address')->nullable();
            $table->string('mentor_name');
            $table->string('mentor_phone', 20);
            $table->text('members')->nullable();
            $table->unsignedInteger('duration_months')->default(3);
            $table->string('cover_letter_file');
            $table->string('proposal_file')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->string('reply_letter_file')->nullable();
            $table->timestamps();
        });

        // 8. Sites Configuration
        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('Geeko Internship');
            $table->string('site_phone', 30)->nullable();
            $table->string('site_email')->nullable();
            $table->text('site_address')->nullable();
            $table->text('site_description')->nullable();
            $table->string('site_logo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sites');
        Schema::dropIfExists('recruitments');
        Schema::dropIfExists('logbooks');
        Schema::dropIfExists('presences');
        Schema::dropIfExists('intern_profiles');
        Schema::dropIfExists('shifts');
        Schema::dropIfExists('buildings');
        Schema::dropIfExists('schools');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'avatar']);
        });
    }
};
