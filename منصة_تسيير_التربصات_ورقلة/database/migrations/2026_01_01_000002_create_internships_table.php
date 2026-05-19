<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('company_name');
            $table->enum('request_type', ['permission', 'help']);
            $table->string('theme');
            $table->string('period_start')->nullable();
            $table->string('period_end')->nullable();
            $table->enum('status', ['pending', 'approved_by_dept', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->string('signed_convention_path')->nullable();
            $table->string('report_path')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('internships');
    }
};
