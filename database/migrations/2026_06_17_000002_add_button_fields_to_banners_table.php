<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('heading')->nullable()->after('button_text');
            $table->string('button_redirect_url')->nullable()->after('heading');
            $table->string('button_bg_color')->nullable()->after('button_redirect_url');
            $table->string('button_text_color')->nullable()->after('button_bg_color');
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['heading', 'button_redirect_url', 'button_bg_color', 'button_text_color']);
        });
    }
};
