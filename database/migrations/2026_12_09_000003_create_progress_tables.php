<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('intro')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('progress_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_page_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('name');
            $table->string('icon', 50);
            $table->string('status', 20)->nullable();
            $table->unsignedTinyInteger('percent')->default(0);
            $table->timestamps();
        });

        Schema::create('progress_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_page_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('title');
            $table->string('when_label')->nullable();
            $table->string('status', 20)->default('incomplete');
            $table->string('icon', 50);
            $table->text('summary')->nullable();
            $table->timestamps();
        });

        $this->importSkim();
    }

    /** The SKIM page that used to be hard-coded in resources/views/skim-progress.blade.php. */
    private function importSkim(): void
    {
        $updated = '2026-12-08 00:00:00';

        $pageId = DB::table('progress_pages')->insertGetId([
            'slug' => 'skim',
            'name' => 'SKIM',
            'intro' => 'Where the new SKIM stands and what comes next. Updated as work moves forward.',
            'is_published' => true,
            'created_at' => $updated,
            'updated_at' => $updated,
        ]);

        $modules = [
            ['Contractor', 'building-office-2', 'in_progress', 10],
            ['Labour', 'user-group', 'in_progress', 5],
            ['Local Transfer', 'arrows-right-left', null, 0],
            ['VDR', 'identification', null, 0],
            ['G1G3', 'clipboard-document-list', null, 0],
            ['Renewal', 'arrow-path', null, 0],
            ['Finance', 'banknotes', null, 0],
            ['Report', 'chart-bar', null, 0],
            ['Configuration', 'cog-6-tooth', null, 0],
        ];

        foreach ($modules as $i => [$name, $icon, $status, $percent]) {
            DB::table('progress_modules')->insert([
                'progress_page_id' => $pageId, 'position' => $i, 'name' => $name, 'icon' => $icon,
                'status' => $status, 'percent' => $percent, 'created_at' => $updated, 'updated_at' => $updated,
            ]);
        }

        $phases = [
            ['Requirements and kick-off', 'Completed · Dec 2026', 'complete', 'flag', 'Project charter'],
            ['Prototype, scope confirmation, and screen design', 'In progress · Dec 2026', 'current', 'squares-2x2', null],
            ['Build the remaining modules', 'Target date to be confirmed', 'incomplete', 'code-bracket', null],
            ['Data migration from the current SKIM', 'Target date to be confirmed', 'incomplete', 'circle-stack', null],
            ['User acceptance testing', 'Target date to be confirmed', 'incomplete', 'clipboard-document-check', null],
            ['Go-live and training', 'Target date to be confirmed', 'incomplete', 'rocket-launch', null],
        ];

        foreach ($phases as $i => [$title, $when, $status, $icon, $summary]) {
            DB::table('progress_phases')->insert([
                'progress_page_id' => $pageId, 'position' => $i, 'title' => $title, 'when_label' => $when,
                'status' => $status, 'icon' => $icon, 'summary' => $summary, 'created_at' => $updated, 'updated_at' => $updated,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_phases');
        Schema::dropIfExists('progress_modules');
        Schema::dropIfExists('progress_pages');
    }
};
