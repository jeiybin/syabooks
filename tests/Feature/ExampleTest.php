<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesCatalogSchema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCatalogSchema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCatalogTables();
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
