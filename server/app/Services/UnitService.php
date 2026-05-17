<?php

namespace App\Services;

use App\Models\Unit;
use Illuminate\Database\Eloquent\Collection;

class UnitService
{
    /**
     * @return Collection<int, Unit>
     */
    public function getAll(): Collection
    {
        return Unit::query()
            ->latest()
            ->get();
    }

    public function create(array $data): Unit
    {
        return Unit::query()->create($data);
    }

    public function update(Unit $unit, array $data): Unit
    {
        $unit->update($data);

        return $unit->refresh();
    }

    public function delete(Unit $unit): void
    {
        $unit->delete();
    }
}
