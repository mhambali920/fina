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
        Schema::create('transaction_ai_extractions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source', 30);
            $table->string('provider')->nullable();
            $table->string('model')->nullable();
            $table->text('prompt')->nullable();
            $table->text('original_content')->nullable();
            $table->string('attachment_path')->nullable();
            $table->json('extracted_payload');
            $table->json('normalized_payload')->nullable();
            $table->decimal('confidence_score', 5, 4)->nullable();
            $table->string('review_status', 30)->default('pending');
            $table->longText('raw_ocr_text')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['transaction_id', 'review_status']);
            $table->index(['source', 'review_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_ai_extractions');
    }
};
