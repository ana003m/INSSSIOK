<?php

namespace App\Repositories\Organizer;

use App\Models\Organizer;
use Illuminate\Database\Eloquent\Collection;

interface OrganizerRepositoryInterface
{
    public function all();

    public function find(int $id): Organizer;

    public function create(array $data): Organizer;

    public function update(Organizer $organizer, array $data): Organizer;

    public function delete(Organizer $organizer): bool;
}
