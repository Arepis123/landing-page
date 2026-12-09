<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Modules get a second progress figure for prototype and screen design, next to
 * development. A page chooses which of the two its clients see first.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('progress_modules', function (Blueprint $table) {
            $table->unsignedTinyInteger('design_percent')->default(0)->after('percent');
        });

        Schema::table('progress_pages', function (Blueprint $table) {
            $table->string('stage', 20)->default('design')->after('is_published');
        });

        // Pages that exist already keep showing development until their screen design figures are in.
        DB::table('progress_pages')->update(['stage' => 'build']);
    }

    public function down(): void
    {
        Schema::table('progress_pages', fn (Blueprint $table) => $table->dropColumn('stage'));
        Schema::table('progress_modules', fn (Blueprint $table) => $table->dropColumn('design_percent'));
    }
};
