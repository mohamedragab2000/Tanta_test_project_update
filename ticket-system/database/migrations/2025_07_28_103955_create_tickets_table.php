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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('title_ticket');
            $table->text('description__ticket')->nullable();
            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open');
            $table->enum('ticket_from', ['Application IOS', 'Application android', 'Desktop window', 'Desktop linux'])->default('Desktop window');

            $table->string('attachment')->nullable();
             $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('user_creator')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
