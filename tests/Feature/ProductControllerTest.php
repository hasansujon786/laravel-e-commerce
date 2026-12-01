<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_store_creates_product_with_fallback_creator(): void
    {
        $fallbackUser = User::factory()->create();
        $brand = Brand::factory()->create();
        $category = Category::factory()->create();

        $response = $this->post(route('products.store'), $this->validPayload($brand, $category));

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'slug' => 'test-product',
            'created_by' => $fallbackUser->id,
            'featured' => 'no',
            'status' => 'draft',
        ]);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_authenticated_user_store_uses_authenticated_creator(): void
    {
        User::factory()->create();
        $authenticatedUser = User::factory()->create();
        $brand = Brand::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($authenticatedUser)
            ->post(route('products.store'), $this->validPayload($brand, $category));

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'slug' => 'test-product',
            'created_by' => $authenticatedUser->id,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(Brand $brand, Category $category): array
    {
        return [
            'name' => 'Test Product',
            'regular_price' => '99.99',
            'sale_price' => '79.99',
            'stock_status' => 'instock',
            'brand_id' => $brand->id,
            'category_id' => $category->id,
        ];
    }
}
