<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            // New GNews fields — all nullable so existing rows are unaffected
            $table->text('article_url')->nullable()->after('url');
            $table->text('image_url')->nullable()->after('article_url');
            $table->string('source_name', 255)->nullable()->after('image_url');
            $table->string('author', 255)->nullable()->after('source_name');
            $table->longText('content')->nullable()->after('author');
            $table->string('sentiment', 20)->nullable()->after('content');

            // Allow country_id to be nullable so global (non-country-specific) articles
            // from the supply chain topic feed can be stored without a country link.
            $table->foreignId('country_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->dropColumn(['article_url', 'image_url', 'source_name', 'author', 'content', 'sentiment']);
            $table->foreignId('country_id')->nullable(false)->change();
        });
    }
};
