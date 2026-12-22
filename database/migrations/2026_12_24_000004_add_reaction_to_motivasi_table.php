<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('motivasi', function (Blueprint $table) {
            $table->string('reaction')->nullable()->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('motivasi', function (Blueprint $table) {
            $table->dropColumn('reaction');
        });
    }
};
