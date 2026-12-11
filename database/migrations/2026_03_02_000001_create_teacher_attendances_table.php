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
        Schema::create('teacher_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->date('date')->index();
            $table->time('check_in_time')->nullable();
            $table->string('check_in_photo')->nullable();
            $table->decimal('check_in_lat', 10, 7)->nullable();
            $table->decimal('check_in_lng', 11, 7)->nullable();
            $table->text('check_in_address')->nullable();
            $table->time('check_out_time')->nullable();
            $table->string('check_out_photo')->nullable();
            $table->decimal('check_out_lat', 10, 7)->nullable();
            $table->decimal('check_out_lng', 11, 7)->nullable();
            $table->text('check_out_address')->nullable();
            $table->enum('status', ['hadir'])->default('hadir');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['teacher_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_attendances');
    }
};
