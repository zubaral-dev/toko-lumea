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
        Schema::create('live_shoppings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('host_name');
            $table->dateTime('schedule_time');
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('stream_url');
            $table->string('status')->default('upcoming'); // upcoming, live, ended
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('live_shoppings');
    }
};
