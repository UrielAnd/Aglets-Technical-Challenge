<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private function productData(array $overrides = []): array
    {
        return array_merge([
            'name'        => 'Tênis Aglets',
            'description' => 'Descrição do produto',
            'price'       => 199.90,
            'stock'       => 10,
        ], $overrides);
    }

    public function test_can_create_product(): void
    {
        $response = $this->postJson('/api/products', $this->productData());

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'Tênis Aglets')
                 ->assertJsonPath('data.price', 199.90);

        $this->assertDatabaseHas('products', ['name' => 'Tênis Aglets']);
    }

    public function test_create_validates_required_fields(): void
    {
        $this->postJson('/api/products', [])
             ->assertStatus(422)
             ->assertJsonValidationErrors(['name', 'price', 'stock']);
    }

    public function test_can_list_products(): void
    {
        Product::factory()->count(3)->create();

        $this->getJson('/api/products')
             ->assertStatus(200)
             ->assertJsonCount(3, 'data');
    }

    public function test_can_filter_by_name(): void
    {
        Product::factory()->create(['name' => 'Mouse Gamer']);
        Product::factory()->create(['name' => 'Teclado']);

        $this->getJson('/api/products?name=Mouse')
             ->assertStatus(200)
             ->assertJsonCount(1, 'data')
             ->assertJsonPath('data.0.name', 'Mouse Gamer');
    }

    public function test_can_filter_by_price_range(): void
    {
        Product::factory()->create(['price' => 50]);
        Product::factory()->create(['price' => 150]);
        Product::factory()->create(['price' => 300]);

        $this->getJson('/api/products?min_price=100&max_price=200')
             ->assertStatus(200)
             ->assertJsonCount(1, 'data')
             ->assertJson(['data' => [['price' => 150.0]]]);
    }

    public function test_can_show_product(): void
    {
        $product = Product::factory()->create();

        $this->getJson("/api/products/{$product->id}")
             ->assertStatus(200)
             ->assertJsonPath('data.id', $product->id);
    }

    public function test_show_returns_404_for_unknown_product(): void
    {
        $this->getJson('/api/products/9999')->assertStatus(404);
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create(['price' => 100]);

        $this->putJson("/api/products/{$product->id}", ['price' => 250])
             ->assertStatus(200)
             ->assertJson(['data' => ['price' => 250.0]]);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $this->deleteJson("/api/products/{$product->id}")
             ->assertStatus(200)
             ->assertJsonPath('message', 'Produto removido com sucesso.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_listing_returns_paginated_response(): void
    {
        Product::factory()->count(5)->create();

        $this->getJson('/api/products?per_page=2')
             ->assertStatus(200)
             ->assertJsonCount(2, 'data')
             ->assertJsonPath('meta.total', 5);
    }
}
