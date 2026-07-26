<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analysis_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 100)->default('General');
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->string('image', 500)->nullable();
            $table->enum('status', ['Draft', 'Published'])->default('Draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_articles');
    }
};
