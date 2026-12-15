<?php

use App\Models\Course;
use App\Models\Lecture;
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
        Schema::create('lectures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->string('theme', length: 400);
            $table->string('teacher', length: 400);
            $table->timestamps();
        });
        Schema::create('lectures_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecture_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->string('file_path', length: 400);
            $table->time('video_time', precision: 0)->nullable();
            $table->integer('page_qty')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lectures');
        Schema::dropIfExists('lectures_files');
    }
};
