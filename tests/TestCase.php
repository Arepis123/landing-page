<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    // Pages read editable content from the database, so every test starts with a fresh one.
    use RefreshDatabase;

    /**
     * Resetting drops every table, so it only ever runs on the in-memory SQLite
     * database phpunit.xml sets up. A cached config (php artisan optimize) or a
     * stray .env could otherwise point the tests at a real database.
     */
    protected function beforeRefreshingDatabase()
    {
        $connection = config('database.default');
        $database = config("database.connections.$connection.database");

        if ($connection !== 'sqlite' || $database !== ':memory:') {
            throw new RuntimeException(
                "Refusing to reset the [$connection] database [$database]: tests only run on in-memory SQLite. Run `php artisan config:clear`, then try again."
            );
        }
    }
}
