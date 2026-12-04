<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_update_persists_changed_fields_and_keeps_creator(): void
    {
        $product = Product::factory()->create();

        $response = $this->put(route('products.update', $product), $this->validUpdatePayload($product));

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success', 'Product updated successfully.');

        $updated = $product->fresh();
        $this->assertSame('Updated Product', $updated->name);
        $this->assertSame('updated-product', $updated->slug);
        $this->assertSame('129.99', $updated->regular_price);
        $this->assertSame('99.99', $updated->sale_price);
        $this->assertSame('outofstock', $updated->stock_status);
        $this->assertSame('yes', $updated->featured);
        $this->assertSame('published', $updated->status);
        $this->assertSame($product->sku, $updated->sku);
        $this->assertSame($product->created_by, $updated->created_by);
    }

    public function test_update_displays_success_message_on_index(): void
    {
        $product = Product::factory()->create();

        $response = $this->followingRedirects()
            ->put(route('products.update', $product), $this->validUpdatePayload($product));

        $response->assertOk()
            ->assertSee('Product updated successfully.');
    }

    public function test_update_replaces_thumbnail_and_deletes_old_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/thumbnails/old.jpg', 'old');

        $product = Product::factory()->create(['thumbnail' => 'products/thumbnails/old.jpg']);

        $response = $this->put(route('products.update', $product), array_merge($this->validUpdatePayload($product), [
            'thumbnail' => UploadedFile::fake()->create('new.jpg', 10, 'image/jpeg'),
        ]));

        $response->assertRedirect(route('products.index'));

        $updated = $product->fresh();
        $this->assertNotSame('products/thumbnails/old.jpg', $updated->thumbnail);
        Storage::disk('public')->assertMissing('products/thumbnails/old.jpg');
        Storage::disk('public')->assertExists($updated->thumbnail);
    }

    public function test_update_keeps_existing_thumbnail_when_no_new_file_is_uploaded(): void
    {
        $product = Product::factory()->create(['thumbnail' => 'products/thumbnails/keep.jpg']);

        $response = $this->put(route('products.update', $product), $this->validUpdatePayload($product));

        $response->assertRedirect(route('products.index'));
        $this->assertSame('products/thumbnails/keep.jpg', $product->fresh()->thumbnail);
    }

    public function test_update_appends_gallery_images_to_existing_ones(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/gallery/one.jpg', 'one');

        $product = Product::factory()->create(['images' => ['products/gallery/one.jpg']]);

        $response = $this->put(route('products.update', $product), array_merge($this->validUpdatePayload($product), [
            'images' => [
                UploadedFile::fake()->create('two.jpg', 10, 'image/jpeg'),
                UploadedFile::fake()->create('three.jpg', 10, 'image/jpeg'),
            ],
        ]));

        $response->assertRedirect(route('products.index'));

        $images = $product->fresh()->images;
        $this->assertCount(3, $images);
        $this->assertSame('products/gallery/one.jpg', $images[0]);
        Storage::disk('public')->assertExists('products/gallery/one.jpg');
        Storage::disk('public')->assertExists($images[1]);
        Storage::disk('public')->assertExists($images[2]);
    }

    public function test_update_keeps_gallery_when_no_new_files_are_uploaded(): void
    {
        $images = ['products/gallery/a.jpg', 'products/gallery/b.jpg'];
        $product = Product::factory()->create(['images' => $images]);

        $response = $this->put(route('products.update', $product), $this->validUpdatePayload($product));

        $response->assertRedirect(route('products.index'));
        $this->assertSame($images, $product->fresh()->images);
    }

    public function test_update_rejects_slug_already_used_by_another_product(): void
    {
        $product = Product::factory()->create();
        $otherProduct = Product::factory()->create();

        $response = $this->from(route('products.edit', $product))
            ->put(route('products.update', $product), array_merge($this->validUpdatePayload($product), [
                'slug' => $otherProduct->slug,
            ]));

        $response->assertRedirect(route('products.edit', $product));
        $response->assertSessionHasErrors('slug');

        $unchanged = $product->fresh();
        $this->assertSame($product->name, $unchanged->name);
        $this->assertSame($product->slug, $unchanged->slug);
    }

    public function test_update_rejects_sku_already_used_by_another_product(): void
    {
        $product = Product::factory()->create();
        $otherProduct = Product::factory()->create();

        $response = $this->from(route('products.edit', $product))
            ->put(route('products.update', $product), array_merge($this->validUpdatePayload($product), [
                'sku' => $otherProduct->sku,
            ]));

        $response->assertRedirect(route('products.edit', $product));
        $response->assertSessionHasErrors('sku');
        $this->assertSame($product->sku, $product->fresh()->sku);
    }

    public function test_update_rejects_more_than_ten_total_gallery_images(): void
    {
        $product = Product::factory()->create([
            'images' => collect(range(1, 9))
                ->map(fn (int $number): string => "products/gallery/{$number}.jpg")
                ->all(),
        ]);

        $response = $this->from(route('products.edit', $product))
            ->put(route('products.update', $product), array_merge($this->validUpdatePayload($product), [
                'images' => [
                    UploadedFile::fake()->create('ten.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('eleven.jpg', 10, 'image/jpeg'),
                ],
            ]));

        $response->assertRedirect(route('products.edit', $product));
        $response->assertSessionHasErrors('images');
        $this->assertCount(9, $product->fresh()->images);
    }

    public function test_update_rejects_invalid_gallery_file(): void
    {
        $images = ['products/gallery/existing.jpg'];
        $product = Product::factory()->create(['images' => $images]);

        $response = $this->from(route('products.edit', $product))
            ->put(route('products.update', $product), array_merge($this->validUpdatePayload($product), [
                'images' => [UploadedFile::fake()->create('notes.pdf', 10)],
            ]));

        $response->assertRedirect(route('products.edit', $product));
        $response->assertSessionHasErrors('images.0');
        $this->assertSame($images, $product->fresh()->images);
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

    /**
     * @return array<string, mixed>
     */
    private function validUpdatePayload(Product $product): array
    {
        return [
            'name' => 'Updated Product',
            'slug' => 'updated-product',
            'sku' => $product->sku,
            'regular_price' => '129.99',
            'sale_price' => '99.99',
            'stock_status' => 'outofstock',
            'featured' => 'yes',
            'status' => 'published',
            'brand_id' => $product->brand_id,
            'category_id' => $product->category_id,
        ];
    }
}
