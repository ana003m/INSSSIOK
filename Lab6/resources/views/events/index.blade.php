@extends('layouts.app')

@section('content')
    <h1>Events</h1>
    <form method="GET" action="{{ route('events.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search...">
        <button type="submit">Search</button>
    </form>

    <a href="{{ route('events.create') }}">Create New Event</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Type</th>
            <th>Date</th>
            <th>Organizer</th>
            <th>Actions</th>
        </tr>
        @foreach($events as $event)
            <tr>
                <td>{{ $event->id }}</td>
                <td>{{ $event->name }}</td>
                <td>{{ $event->type }}</td>
                <td>{{ $event->date }}</td>
                <td>{{ $event->organizer->full_name ?? '-' }}</td>
                <td>
                    <a href="{{ route('events.show', $event->id) }}">View</a>
                    <a href="{{ route('events.edit', $event->id) }}">Edit</a>
                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this event?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    {{ $events->links() }}
@endsection
