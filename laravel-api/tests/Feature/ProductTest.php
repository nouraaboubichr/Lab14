<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_and_list_products(): void
    {
        $this->postJson('/api/products', ['name' => 'Clavier', 'price' => 79.99])->assertCreated();
        $this->getJson('/api/products')->assertOk()->assertJsonStructure(['*' => ['id', 'name', 'price']]);
    }
}
