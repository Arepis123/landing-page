<?php

namespace Tests\Feature;

use Tests\TestCase;

class SkimProgressTest extends TestCase
{
    public function test_progress_page_lists_all_nine_modules(): void
    {
        $res = $this->get('/skim-progress')->assertOk();

        foreach (['Contractor', 'Labour', 'Local Transfer', 'VDR', 'G1G3', 'Renewal', 'Finance', 'Report', 'Administration'] as $i => $module) {
            $res->assertSee($module)->assertSee('Module '.($i + 1));
        }

        $res->assertSee('SKIM 2.0')
            ->assertSee('Roadmap')
            ->assertSee('To confirm')
            ->assertSee('Recent updates')
            ->assertSee('data-flux-progress', false);
    }

    public function test_progress_page_is_kept_out_of_search_results(): void
    {
        $this->get('/skim-progress')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<link rel="canonical" href="https://'.config('site.domain').'/skim-progress">', false);
    }

    public function test_landing_page_is_unchanged(): void
    {
        $res = $this->get('/')->assertOk()->assertDontSee('/skim-progress', false);

        $this->assertFalse($res->headers->has('X-Robots-Tag'));
    }
}
