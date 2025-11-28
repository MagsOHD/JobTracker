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
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->foreignId('contact_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('type', ['phone_screen', 'technical', 'cultural', 'final'])->default('phone_screen');
            $table->dateTime('scheduled_at');
            $table->integer('duration')->nullable();
            $table->string('platform')->nullable();
            $table->string('meeting_link')->nullable();
            $table->text('preparation_notes')->nullable();
            $table->text('feedback')->nullable();
            $table->boolean('completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
