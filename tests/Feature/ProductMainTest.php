<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductMainTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_get_list_product(): void
    {
        $response = $this->get('/api/products');
        $response->json();
        dd($response);
        

        $response->assertStatus(200);
    }
}
