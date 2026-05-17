<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_ingredients(): void
    {
        $ingredient = Ingredient::factory()->create();

        $response = $this->getJson('/api/ingredients');

        $response
            ->assertOk()
            ->assertJsonPath('0.id', $ingredient->id)
            ->assertJsonPath('0.title', $ingredient->title)
            ->assertJsonPath('0.unit.id', $ingredient->unit_id);
    }

    public function test_it_creates_an_ingredient(): void
    {
        $unit = Unit::factory()->create();

        $response = $this->postJson('/api/ingredients', [
            'title' => 'Flour',
            'image' => null,
            'unit_id' => $unit->id,
            'description' => 'All purpose flour',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('title', 'Flour')
            ->assertJsonPath('unit.id', $unit->id);

        $this->assertDatabaseHas('ingredients', [
            'title' => 'Flour',
            'unit_id' => $unit->id,
        ]);
    }

    public function test_it_shows_an_ingredient(): void
    {
        $ingredient = Ingredient::factory()->create();

        $response = $this->getJson("/api/ingredients/{$ingredient->id}");

        $response
            ->assertOk()
            ->assertJsonPath('id', $ingredient->id)
            ->assertJsonPath('title', $ingredient->title)
            ->assertJsonPath('unit.id', $ingredient->unit_id);
    }

    public function test_it_updates_an_ingredient(): void
    {
        $ingredient = Ingredient::factory()->create();
        $unit = Unit::factory()->create();

        $response = $this->putJson("/api/ingredients/{$ingredient->id}", [
            'title' => 'Sugar',
            'image' => 'base64-image',
            'unit_id' => $unit->id,
            'description' => 'White sugar',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('title', 'Sugar')
            ->assertJsonPath('image', 'base64-image')
            ->assertJsonPath('unit.id', $unit->id);

        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'title' => 'Sugar',
            'unit_id' => $unit->id,
        ]);
    }

    public function test_it_deletes_an_ingredient(): void
    {
        $ingredient = Ingredient::factory()->create();

        $response = $this->deleteJson("/api/ingredients/{$ingredient->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('ingredients', [
            'id' => $ingredient->id,
        ]);
    }
}
