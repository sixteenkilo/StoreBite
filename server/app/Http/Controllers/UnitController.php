<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Services\UnitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function __construct(
        private readonly UnitService $unitService,
    ) {}

    /**
     * Получить список всех единиц измерения.
     */
    public function index(): JsonResponse
    {
        return response()->json($this->unitService->getAll());
    }

    /**
     * Создать новую единицу измерения.
     */
    public function store(Request $request): JsonResponse
    {
        $unit = $this->unitService->create($this->validateUnit($request));

        return response()->json($unit, 201);
    }

    /**
     * Показать одну единицу измерения.
     */
    public function show(Unit $unit): JsonResponse
    {
        return response()->json($unit);
    }

    /**
     * Обновить единицу измерения.
     */
    public function update(Request $request, Unit $unit): JsonResponse
    {
        $unit = $this->unitService->update($unit, $this->validateUnit($request, $unit));

        return response()->json($unit);
    }

    /**
     * Удалить единицу измерения.
     */
    public function destroy(Unit $unit): Response
    {
        $this->unitService->delete($unit);

        return response()->noContent();
    }

    /**
     * Проверить данные из запроса перед созданием или обновлением.
     *
     * @return array{title: string, short_title: string}
     */
    private function validateUnit(Request $request, ?Unit $unit = null): array
    {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('units', 'title')->ignore($unit),
            ],
            'short_title' => [
                'required',
                'string',
                'max:16',
                Rule::unique('units', 'short_title')->ignore($unit),
            ],
        ]);
    }
}
