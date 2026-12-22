<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->string('full_name')->nullable();
            $table->string('nickname')->nullable();
            $table->string('mbti')->nullable();
            $table->string('birthday')->nullable();
            $table->text('favorite_things')->nullable();
            $table->text('favorite_music')->nullable();
            $table->text('likes')->nullable();
            $table->text('dislikes')->nullable();
            $table->text('habits')->nullable();
            $table->text('random_facts')->nullable();
            $table->string('profile_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->dropColumn(['full_name','nickname','mbti','birthday','favorite_things','favorite_music','likes','dislikes','habits','random_facts','profile_image']);
        });
    }
};
