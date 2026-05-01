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
        Schema::create('document_reviws', function (Blueprint $table) {
            $table->id();

            $table->foreignId('document_process_id')->constrained()->cascadeOnDelete();

            $table->foreignId('reviewed_by')->constrained('users')->cascadeOnDelete();
        
            $table->text('general_comments')->nullable();
            $table->text('recommendations')->nullable();

            $table->integer('version_number');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_reviws');
    }
};
