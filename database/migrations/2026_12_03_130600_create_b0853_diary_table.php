<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0853_diary', function (Blueprint $table) {
            $table->id();
            $table->string('location_name');
            $table->date('follow_up_on')->nullable();
            $table->boolean('closed_flag')->default(false);
            $table->string('severity');
            $table->boolean('public_flag')->default(false);
            $table->text('diary_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0853_diary');
    }
};
