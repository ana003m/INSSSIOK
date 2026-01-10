<?php

namespace App\Repositories\Event;

use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;

class EventRepository implements EventRepositoryInterface
{
    public function all(): Collection
    {
        return Event::all();
    }

    public function find(int $id): Event
    {
        return Event::query()->findOrFail($id);
    }

    public function create(array $data): Event
    {
        return Event::query()->create($data);
    }

    public function update(int $id, array $data): Event
    {
        $event = Event::findOrFail($id);
        $event->update($data);

        return $event;

    }

    public function delete(Event $event): bool
    {
        return $event->delete();
    }

    public function search(?string $search): \Illuminate\Pagination\LengthAwarePaginator|\Illuminate\Pagination\AbstractPaginator
    {
        return Event::query()
            ->when($search, fn($query) =>
            $query->where('name', 'LIKE', "%{$search}%")
            )
            ->paginate(10)
            ->withQueryString();
    }

    public function filter(?string $search, ?string $type, ?int $organizerId)
    {
        return Event::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->when($type, function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when($organizerId, function ($query) use ($organizerId) {
                $query->where('organizer_id', $organizerId);
            })
            ->with('organizer')
            ->paginate(10)
            ->withQueryString();
    }

}
