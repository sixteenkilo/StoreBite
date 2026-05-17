<?php

namespace App\Services;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Collection;

class IngredientService
{
    /**
     * @return Collection<int, Ingredient>
     */
    public function getAll(): Collection
    {
        return Ingredient::query()
            ->with('unit')
            ->latest()
            ->get();
    }

    public function create(array $data): Ingredient
    {
        return Ingredient::query()
            ->create($data)
            ->load('unit');
    }

    public function update(Ingredient $ingredient, array $data): Ingredient
    {
        $ingredient->update($data);

        return $ingredient->refresh()->load('unit');
    }

    public function delete(Ingredient $ingredient): void
    {
        $ingredient->delete();
    }
}
