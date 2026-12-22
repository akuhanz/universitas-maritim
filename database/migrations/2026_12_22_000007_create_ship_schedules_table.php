<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ship_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maritime_course_id')->constrained()->restrictOnDelete();
            $table->string('ship_name', 150);
            $table->string('departure_port', 150);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 20)->default('dijadwalkan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ship_schedules');
    }
};
