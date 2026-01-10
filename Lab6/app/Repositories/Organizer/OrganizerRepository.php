<?php

namespace App\Repositories\Organizer;

use App\Models\Organizer;
use Illuminate\Database\Eloquent\Collection;

class OrganizerRepository implements OrganizerRepositoryInterface
{
    public function all():  \Illuminate\Pagination\LengthAwarePaginator|\Illuminate\Pagination\AbstractPaginator
    {

        return Organizer::paginate(10);
    }

    public function find(int $id): Organizer
    {
        return Organizer::query()->findOrFail($id);
    }

    public function create(array $data): Organizer
    {
        return Organizer::query()->create($data);
    }

    public function update(Organizer $organizer, array $data): Organizer
    {
        $organizer->update($data);

        return $organizer;

    }

    public function delete(Organizer $organizer): bool
    {
        return $organizer->delete();
    }
}
