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
        Schema::create('wedding_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('venue_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->string('event_type')->default('ceremony');
            $table->string('title');
            $table->dateTimeTz('start_at')->nullable();
            $table->dateTimeTz('end_at')->nullable();
            $table->string('timezone')->default(config('app.timezone'));
            $table->string('dress_code')->nullable();
            $table->string('live_stream_url')->nullable();
            $table->string('meeting_link')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedTinyInteger('display_order')->default(1);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wedding_events');
    }
};
