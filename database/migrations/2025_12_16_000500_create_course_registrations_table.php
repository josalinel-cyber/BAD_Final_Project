<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_registrations', function (Blueprint $table) {
            $table->id('RegistrationID');
            $table->foreignId('StudentID')->constrained('students', 'StudentID')->onDelete('cascade');
            $table->foreignId('SectionID')->constrained('course_sections', 'SectionID')->onDelete('cascade');
            $table->string('Status')->nullable();
            $table->dateTime('DateRegistered')->nullable();
            $table->foreignId('ApprovedBy')->nullable()->constrained('staff', 'StaffID')->onDelete('set null');
            $table->string('Remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_registrations');
    }
};
