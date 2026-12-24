<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Tests that use RefreshDatabase start from a database with the admin roles and the
     * website's starting content. The in-memory test database is migrated once per run,
     * so seeding is set here for every test rather than per test class.
     */
    protected $seed = true;
}
