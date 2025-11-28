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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('job_title');
            $table->text('description')->nullable();
            $table->string('job_url')->nullable();
            $table->json('required_skills')->nullable();
            $table->string('location')->nullable();
            $table->string('contract_type')->nullable();
            $table->string('salary')->nullable();
            $table->enum('status', [
                'wishlist',
                'applied',
                'phone_screen',
                'technical',
                'onsite',
                'offer',
                'accepted',
                'rejected',
                'ghosted'
            ])->default('wishlist');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->integer('match_score')->nullable();
            $table->string('source')->nullable();
            $table->date('applied_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
