<?php

namespace Tests\Feature;

use App\Models\Goods;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GoodsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Sanctum::actingAs(User::factory()->create());
    }

    public function test_index_is_paginated(): void
    {
        Goods::factory(20)->create();

        $this->getJson('/api/goods?per_page=5&page=2')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('per_page', 5)
            ->assertJsonPath('total', 20);
    }

    public function test_index_filters_by_name_substring(): void
    {
        Goods::factory()->create(['name' => 'Red chair']);
        Goods::factory()->create(['name' => 'Blue table']);

        $this->getJson('/api/goods?search=red')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Red chair');
    }

    public function test_search_treats_wildcards_literally(): void
    {
        Goods::factory()->create(['name' => 'Chair']);

        $this->getJson('/api/goods?search=%25')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_per_page_is_limited_to_100(): void
    {
        $this->getJson('/api/goods?per_page=101')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');
    }

    public function test_show_returns_one_item(): void
    {
        $goods = Goods::factory()->create(['name' => 'Green lamp']);

        $this->getJson("/api/goods/{$goods->id}")
            ->assertOk()
            ->assertJsonPath('name', 'Green lamp');
    }

    public function test_show_returns_404_for_unknown_items(): void
    {
        $this->getJson('/api/goods/999')->assertNotFound();
    }
}
