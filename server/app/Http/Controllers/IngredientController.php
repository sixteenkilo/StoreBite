<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Services\IngredientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class IngredientController extends Controller
{
    public function __construct(
        private readonly IngredientService $ingredientService,
    ) {}

    /**
     * Получить список всех ингредиентов.
     */
    public function index(): JsonResponse
    {
        return response()->json($this->ingredientService->getAll());
    }

    /**
     * Создать новый ингредиент.
     */
    public function store(Request $request): JsonResponse
    {
        $ingredient = $this->ingredientService->create($this->validateIngredient($request));

        return response()->json($ingredient, 201);
    }

    /**
     * Показать один ингредиент.
     */
    public function show(Ingredient $ingredient): JsonResponse
    {
        return response()->json($ingredient->load('unit'));
    }

    /**
     * Обновить ингредиент.
     */
    public function update(Request $request, Ingredient $ingredient): JsonResponse
    {
        $ingredient = $this->ingredientService->update($ingredient, $this->validateIngredient($request, $ingredient));

        return response()->json($ingredient);
    }

    /**
     * Удалить ингредиент.
     */
    public function destroy(Ingredient $ingredient): Response
    {
        $this->ingredientService->delete($ingredient);

        return response()->noContent();
    }

    /**
     * Проверить данные из запроса перед созданием или обновлением.
     *
     * @return array{title: string, image?: string|null, unit_id: int, description?: string|null}
     */
    private function validateIngredient(Request $request, ?Ingredient $ingredient = null): array
    {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ingredients', 'title')->ignore($ingredient),
            ],
            'image' => [
                'nullable',
                'string',
            ],
            'unit_id' => [
                'required',
                'integer',
                Rule::exists('units', 'id'),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);
    }
}
