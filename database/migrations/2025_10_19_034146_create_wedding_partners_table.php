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
        Schema::create('wedding_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('role')->default('pengantin');
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->string('honorific')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('profession')->nullable();
            $table->string('instagram_username')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('twitter_username')->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable();
            $table->unsignedTinyInteger('display_order')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wedding_partners');
    }
};
