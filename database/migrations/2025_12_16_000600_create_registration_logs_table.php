<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_logs', function (Blueprint $table) {
            $table->id('LogID');
            $table->foreignId('RegistrationID')->constrained('course_registrations', 'RegistrationID')->onDelete('cascade');
            $table->string('Action', 100);
            $table->dateTime('ActionTimestamp');
            $table->foreignId('PerformedBy')->nullable()->constrained('staff', 'StaffID')->onDelete('set null');
            $table->string('Notes', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_logs');
    }
};
