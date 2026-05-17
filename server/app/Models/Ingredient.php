<?php

namespace App\Models;

use Database\Factories\IngredientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id ID ингредиента
 * @property string $title Название
 * @property string|null $image Изображение в формате base64
 * @property int $unit_id ID единицы измерения
 * @property string|null $description Описание
 * @property-read Unit $unit Единица измерения
 */
#[Fillable([
    'title',
    'image',
    'unit_id',
    'description',
])]
class Ingredient extends Model
{
    /** @use HasFactory<IngredientFactory> */
    use HasFactory;

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
