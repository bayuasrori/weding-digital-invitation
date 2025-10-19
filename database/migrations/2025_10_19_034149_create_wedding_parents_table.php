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
        Schema::create('wedding_parents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_partner_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('relation')->default('parent');
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->string('honorific')->nullable();
            $table->boolean('is_deceased')->default(false);
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('address_line')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wedding_parents');
    }
};
