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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->date('event_date');
            $table->time('time');
            $table->string('location');
            $table->unsignedInteger('capacity');
            $table->string('status');
            $table->timestamps();
        });
    }

/**{ json
	"title": "Graduation",
	"description": "efregrt",
	"event_date": "2026-1-1",
	"time": "12:1:1",
	"location": "gymnasium",
	"capacity": "500",
	"status": "full"
}*/

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
