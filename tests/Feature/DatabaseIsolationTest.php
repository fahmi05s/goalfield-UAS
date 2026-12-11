<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DatabaseIsolationTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_database_isolation(): void
    {
        $this->assertSame('sqlite', config('database.default'));

        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
    }
}
