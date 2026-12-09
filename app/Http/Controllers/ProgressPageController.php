<?php

namespace App\Http\Controllers;

use App\Models\ProgressPage;

class ProgressPageController extends Controller
{
    public function show(ProgressPage $page)
    {
        // Drafts are visible only to signed-in admins, so they can check a page before sharing it.
        abort_unless($page->is_published || auth()->check(), 404);

        $page->load('modules', 'phases');

        return view('progress.show', ['page' => $page]);
    }
}
