<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SommeTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_is_somme_working(): void
    {
        $response = $this->get('/somme/5/3');

        $response->assertStatus(200);
        $response->assertSee('8');
    }
}
