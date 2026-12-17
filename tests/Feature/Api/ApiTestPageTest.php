<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class ApiTestPageTest extends TestCase
{
    public function test_local_api_test_page_renders(): void
    {
        config(['app.env' => 'local']);

        $this->get('/api-test')
            ->assertOk()
            ->assertSee('API testen')
            ->assertSee('/api/portfolio');
    }

    public function test_api_test_page_is_hidden_outside_local_environment(): void
    {
        config(['app.env' => 'production']);

        $this->get('/api-test')->assertNotFound();
    }
}