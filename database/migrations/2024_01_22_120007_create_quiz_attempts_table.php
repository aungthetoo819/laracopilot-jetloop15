<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            $table->integer('score');
            $table->boolean('passed')->default(false);
            $table->json('answers');
            $table->timestamp('completed_at');
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('quiz_attempts');
    }
};